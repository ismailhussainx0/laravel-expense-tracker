<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>Add Category Form</h1>

    <form action="category/store" method="post">
        @csrf

        <input type="text" name="category_name" placeholder="Category Name">

        @error('category_name')
            <p>{{ $message }}</p>
        @enderror
        
        <select name="category_type">
            <option value="income">Income</option>
            <option value="expense">Expense</option>
        </select>

        @error('category_type')
            <p>{{ $message }}</p>
        @enderror

        <button>Submit</button>

    </form>


</body>
</html>