<?php

class ProductController
{
    private ProductModel $products;

    public function __construct()
    {
        $this->products = new ProductModel();
    }

    public function index()
    {
        try {
            Response::json($this->products->all());
        } catch (mysqli_sql_exception $e) {
            Response::json(['error' => 'Database error', 'message' => $e->getMessage()], 500);
        }
    }

    public function show(Request $request)
    {
        $id = (int) $request->param('id', 0);
        if ($id <= 0) {
            Response::json(['error' => 'Invalid or missing id'], 400);
            return;
        }

        try {
            $product = $this->products->findById($id);

            if (!$product) {
                Response::json(['error' => 'Product not found'], 404);
                return;
            }

            Response::json($product);
        } catch (mysqli_sql_exception $e) {
            Response::json(['error' => 'Database error', 'message' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        $data = $request->body();
        $sku = trim((string) ($data['sku'] ?? ''));
        $name = trim((string) ($data['product_name'] ?? ''));
        $description = trim((string) ($data['product_description'] ?? ''));
        $qty = $data['product_qty'] ?? null;
        $price = $data['product_price'] ?? null;

        if ($sku === '') {
            Response::json(['error' => 'SKU is required'], 422);
            return;
        }

        if ($name === '') {
            Response::json(['error' => 'Product name is required'], 422);
            return;
        }

        if (!is_numeric($qty) || (int) $qty < 0) {
            Response::json(['error' => 'Valid product_qty is required'], 422);
            return;
        }

        if (!is_numeric($price) || (int) $price < 0) {
            Response::json(['error' => 'Valid product_price is required'], 422);
            return;
        }

        try {
            $id = $this->products->create($sku, $name, $description, (int) $qty, (int) $price);
            Response::json([
                'message' => 'Product created',
                'id' => $id,
                'sku' => $sku,
                'product_name' => $name,
                'product_description' => $description,
                'product_qty' => (int) $qty,
                'product_price' => (int) $price,
            ], 201);
        } catch (mysqli_sql_exception $e) {
            Response::json(['error' => 'Database error', 'message' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request)
    {
        $id = (int) $request->param('id', 0);
        $data = $request->body();
        $sku = trim((string) ($data['sku'] ?? ''));
        $name = trim((string) ($data['product_name'] ?? ''));
        $description = trim((string) ($data['product_description'] ?? ''));
        $qty = $data['product_qty'] ?? null;
        $price = $data['product_price'] ?? null;

        if ($id <= 0) {
            Response::json(['error' => 'Invalid id'], 400);
            return;
        }

        if ($sku === '') {
            Response::json(['error' => 'SKU is required'], 422);
            return;
        }

        if ($name === '') {
            Response::json(['error' => 'Product name is required'], 422);
            return;
        }

        if (!is_numeric($qty) || (int) $qty < 0) {
            Response::json(['error' => 'Valid product_qty is required'], 422);
            return;
        }

        if (!is_numeric($price) || (int) $price < 0) {
            Response::json(['error' => 'Valid product_price is required'], 422);
            return;
        }

        try {
            $existing = $this->products->findById($id);
            if (!$existing) {
                Response::json(['error' => 'Product not found'], 404);
                return;
            }

            $this->products->update($id, $sku, $name, $description, (int) $qty, (int) $price);
            Response::json([
                'message' => 'Product updated',
                'id' => $id,
                'sku' => $sku,
                'product_name' => $name,
                'product_description' => $description,
                'product_qty' => (int) $qty,
                'product_price' => (int) $price,
            ]);
        } catch (mysqli_sql_exception $e) {
            Response::json(['error' => 'Database error', 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request)
    {
        $id = (int) $request->param('id', 0);
        if ($id <= 0) {
            Response::json(['error' => 'Invalid id'], 400);
            return;
        }

        try {
            $existing = $this->products->findById($id);
            if (!$existing) {
                Response::json(['error' => 'Product not found'], 404);
                return;
            }

            $this->products->delete($id);
            Response::json(['message' => 'Product deleted'], 200);
        } catch (mysqli_sql_exception $e) {
            Response::json(['error' => 'Database error', 'message' => $e->getMessage()], 500);
        }
    }
}
