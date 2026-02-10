<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet">

    <title>Login</title>
</head>

<style>
    body {
        background-color:orange;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        
    }
    .Card{
        color: whitesmoke;
        display: flex;
        flex-direction: column; 
        align-items: center;
        background-color: black;
        width: 300px;
        height: 300px;
        padding: 20px;
        border-radius: 10px;
    }
    input {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 5px;
    }
    form {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    button {
        width: 80%;
        padding: 10px;
        border: none;
        border-radius: 5px;
        background-color: orange;
        color: black;
        font-weight: bold;
        cursor: pointer;
    }
    button:hover {
        background-color: darkorange;
    }
</style>

<body>
    @include('navbar')
<div class="Card">

    <h2>Login</h2>
    
    <form id="loginForm">
        <input type="email" name="email" placeholder="Email" required><br><br>
    
        <input type="password" name="password" placeholder="Password" required><br><br>
    
        <button type="submit">Login</button>
    </form>
    
    <p id="error" style="color:red;"></p>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const form = e.target;

    const response = await fetch('http://127.0.0.1:8000/api/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            email: form.email.value,
            password: form.password.value
        })
    });

    if (response.ok) {
        window.location.href = '/map';
    } else {
        document.getElementById('error').innerText =
            'Invalid email or password';
    }
});
</script>

</body>
</html>
