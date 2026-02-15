<?php

class UserController
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function index()
    {
        try {
            Response::json($this->users->all());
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
            $user = $this->users->findById($id);

            if (!$user) {
                Response::json(['error' => 'User not found'], 404);
                return;
            }

            Response::json($user);
        } catch (mysqli_sql_exception $e) {
            Response::json(['error' => 'Database error', 'message' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        $data = $request->body();
        $name = trim((string) ($data['name'] ?? ''));

        if ($name === '') {
            Response::json(['error' => 'Name is required'], 422);
            return;
        }

        try {
            $id = $this->users->create($name);
            Response::json([
                'message' => 'User created',
                'id' => $id,
                'name' => $name,
            ], 201);
        } catch (mysqli_sql_exception $e) {
            Response::json(['error' => 'Database error', 'message' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request)
    {
        $id = (int) $request->param('id', 0);
        $data = $request->body();
        $name = trim((string) ($data['name'] ?? ''));

        if ($id <= 0) {
            Response::json(['error' => 'Invalid id'], 400);
            return;
        }

        if ($name === '') {
            Response::json(['error' => 'Name is required'], 422);
            return;
        }

        try {
            $existing = $this->users->findById($id);
            if (!$existing) {
                Response::json(['error' => 'User not found'], 404);
                return;
            }

            $this->users->update($id, $name);
            Response::json([
                'message' => 'User updated',
                'id' => $id,
                'name' => $name,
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
            $existing = $this->users->findById($id);
            if (!$existing) {
                Response::json(['error' => 'User not found'], 404);
                return;
            }

            $this->users->delete($id);
            Response::json(['message' => 'User deleted'], 200);
        } catch (mysqli_sql_exception $e) {
            Response::json(['error' => 'Database error', 'message' => $e->getMessage()], 500);
        }
    }
}
