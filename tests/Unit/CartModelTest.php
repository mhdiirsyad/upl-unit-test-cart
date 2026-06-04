<?php

namespace Tests\Unit;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use PHPUnit\Framework\TestCase;

class CartModelTest extends TestCase
{
    /**
     * Menguji kalkulasi grand total keranjang belanja.
     */
    public function test_it_can_calculate_grand_total_correctly()
    {
        $cart = new Cart();

        $productA = new Product();
        $productA->price = 50000;
        
        $item1 = new CartItem();
        $item1->setRelation('product', $productA);
        $item1->qty = 2; 

        $productB = new Product();
        $productB->price = 15000;
        
        $item2 = new CartItem();
        $item2->setRelation('product', $productB);
        $item2->qty = 3; 

        $cart->setRelation('items', collect([$item1, $item2]));

        $grandTotal = $cart->getGrandTotal();

        // 3. Assert (Validasi apakah hasilnya 145.000)
        $this->assertEquals(145000, $grandTotal);
    }

    /**
     * Menguji kalkulasi total jumlah barang (kuantitas) di keranjang.
     */
    public function test_it_can_calculate_total_item_count_correctly()
    {
        $cart = new Cart();

        $item1 = new CartItem();
        $item1->qty = 3; 

        $item2 = new CartItem();
        $item2->qty = 5; 

        $cart->setRelation('items', collect([$item1, $item2]));

        $totalCount = $cart->getTotalItemCount();

        $this->assertEquals(8, $totalCount);
    }
}
