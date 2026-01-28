<style>
.admin-sidebar nav ul {
    display: flex;           
    flex-direction: row;    
    list-style-type: none;  
    padding: 0;             
    margin: 0;               
    gap: 15px;               
}

.admin-sidebar nav ul li {
    padding: 8px 12px;
}

.admin-sidebar nav ul li a {
    text-decoration: none;   
    color: inherit;         
}

.admin-sidebar nav ul li a:hover {
    text-decoration: underline;
}
</style>

<aside class="admin-sidebar">
    <nav>
        <ul>
            <li><a href="../index.php" target="_blank">ESH-Home</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="products.php">Manage Products</a></li>
            <li><a href="orders.php">View Orders</a></li>
            <li><a href="users.php">Manage Users</a></li>
        </ul>
    </nav>
</aside>
<main class="admin-content">