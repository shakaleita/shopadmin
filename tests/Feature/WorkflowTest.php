<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Product;
use App\Models\Order;
class OrderWorkflowTest extends TestCase {
 use RefreshDatabase;
 public function test_order_pricing_and_status_rules(): void {
  $this->post('/products',['sku'=>'SHOP-1','name'=>'Desk lamp','price_cents'=>2500])->assertRedirect();
  $p=Product::where('sku','SHOP-1')->firstOrFail();
  $this->post('/orders',['customer_name'=>'Taylor','customer_email'=>'taylor@example.com','product_id'=>$p->id,'quantity'=>2])->assertRedirect();
  $order=Order::firstOrFail();
  $this->assertSame(5000,(int)$order->total_cents);
  $this->post('/orders/'.$order->id.'/status',['status'=>'delivered'])->assertSessionHasErrors('status');
  $this->post('/orders/'.$order->id.'/status',['status'=>'processing'])->assertRedirect();
  $this->assertSame('processing',$order->fresh()->status);
 }
 public function test_atomic_order_batch(): void {
  $this->post('/products',['sku'=>'BATCH-SHOP','name'=>'Demo','price_cents'=>100])->assertRedirect();
  $p=Product::where('sku','BATCH-SHOP')->firstOrFail();
  foreach(['A','B'] as $name)$this->post('/orders',['customer_name'=>$name,'customer_email'=>strtolower($name).'@example.com','product_id'=>$p->id,'quantity'=>1])->assertRedirect();
  $orders=Order::orderBy('id')->get();$a=$orders[0];$b=$orders[1];
  $changes=[['id'=>$a->id,'expected'=>'pending','status'=>'processing'],['id'=>$b->id,'expected'=>'pending','status'=>'delivered']];
  $this->postJson('/api/orders/batch-status',['changes'=>$changes])->assertStatus(422);
  $this->assertSame('pending',$a->fresh()->status);
  $this->assertDatabaseMissing('order_status_events',['order_id'=>$a->id]);
  $changes[1]['status']='processing';
  $this->postJson('/api/orders/batch-status',['changes'=>$changes])->assertOk()->assertJson(['changed'=>2]);
  $this->assertSame('processing',$a->fresh()->status);
  $this->postJson('/api/orders/batch-status',['changes'=>$changes])->assertStatus(422);
 }
}
