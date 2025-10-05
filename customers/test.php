<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            text-align: center;
        }
        .container {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: none;
        }
        h1, h2 {
            color: #333;
        }
        button {
            background: blue;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s ease;
        }
        button:hover {
            background: darkblue;
        }
        #search-bar {
            margin-bottom: 20px;
            padding: 10px;
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .actions button {
            background: #28a745;
            margin: 2px;
        }
        .actions button:hover {
            background: #218838;
        }
        .actions button.delete {
            background: #dc3545;
        }
        .actions button.delete:hover {
            background: #c82333;
        }
        .pagination {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .pagination button {
            background: #6c757d;
        }
        .pagination button:hover {
            background: #5a6268;
        }
        /* Update Form Styles */
        #updateCustomer {
            display: none; /* Hidden by default */
        }
        #updateCustomerForm {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        #updateCustomerForm input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        #updateCustomerForm button {
            background: green;
            margin-top: 20px;
        }
        #updateCustomerForm button:hover {
            background: darkgreen;
        }
    </style>
</head>
<body>
    <div class="container" id="dashboard" style="display: block;">
        <h1>Customer Dashboard</h1>
        <button onclick="showSection('addCustomer')">Add Customer</button>
        <button onclick="showSection('searchCustomer')">Search Customer</button>
    </div>

    <div class="container" id="addCustomer">
        <h2>Add Customer</h2>
        <form id="addCustomerForm">
            <input type="text" id="first-name" name="first-name" placeholder="First Name" required>
            <input type="text" id="last-name" name="last-name" placeholder="Last Name" required>
            <input type="text" id="company" name="company" placeholder="Company" required>
            <input type="text" id="city" name="city" placeholder="City" required>
            <input type="text" id="country" name="country" placeholder="Country" required>
            <input type="text" id="phone" name="phone" placeholder="Phone" required>
            <input type="email" id="email" name="email" placeholder="Email" required>
            <button type="submit">Add Customer</button>
        </form>
        <button onclick="showSection('dashboard')">Back to Dashboard</button>
    </div>

    <div class="container" id="searchCustomer">
        <h2>Search Customers</h2>
        <input type="text" id="search-bar" placeholder="Search by name..." oninput="filterTable()">
        <table>
            <thead>
                <tr>
                    <th>Index</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Company</th>
                    <th>Country</th>
                    <th>Phone 1</th>
                    <th>Email</th>
                    <th>Subscription Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="customerTable"></tbody>
        </table>
        <div class="pagination">
            <button onclick="prevPage()">Previous</button>
            <button onclick="nextPage()">Next</button>
        </div>
        <button onclick="showSection('dashboard')">Back to Dashboard</button>
    </div>

    <!-- Update Customer Section -->
    <div class="container" id="updateCustomer">
        <h2>Update Customer</h2>
        <form id="updateCustomerForm">
            <input type="hidden" id="update-index" name="update-index">
            <input type="text" id="update-first-name" name="update-first-name" placeholder="First Name" required>
            <input type="text" id="update-last-name" name="update-last-name" placeholder="Last Name" required>
            <input type="text" id="update-company" name="update-company" placeholder="Company" required>
            <input type="text" id="update-country" name="update-country" placeholder="Country" required>
            <input type="text" id="update-phone" name="update-phone" placeholder="Phone 1" required>
            <input type="email" id="update-email" name="update-email" placeholder="Email" required>
            <input type="text" id="update-subscription-date" name="update-subscription-date" placeholder="Subscription Date" readonly>
            <button type="submit">Update Customer</button>
            <button type="button" onclick="showSection('searchCustomer')">Cancel</button>
        </form>
    </div>

    <script>
        let customers = []; // Original customer data
        let filteredCustomers = []; // Filtered customer data for display
        let currentPage = 1;
        const rowsPerPage = 20;

        function showSection(sectionId) {
            document.querySelectorAll('.container').forEach(section => {
                section.style.display = 'none';
            });
            const targetSection = document.getElementById(sectionId);
            if (targetSection) {
                targetSection.style.display = 'block';
            } else {
                console.error("Section not found:", sectionId);
            }

            if (sectionId === 'searchCustomer') {
                loadCustomers();
            }
        }


        function loadCustomers() {
            fetch('api.php/customers_1000__1_')
                .then(response => response.json())
                .then(data => {
                    customers = data; // Store the original data
                    filteredCustomers = data; // Initialize filtered data
                    displayCustomers();
                })
                .catch(error => console.error('Error:', error));
        }

        function displayCustomers() {
            const tableBody = document.getElementById('customerTable');
            tableBody.innerHTML = '';
            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;
            const paginatedItems = filteredCustomers.slice(start, end); // Use filteredCustomers
            paginatedItems.forEach(customer => {
                const row = `<tr>
                    <td>${customer.Index}</td>
                    <td>${customer['First Name']}</td>
                    <td>${customer['Last Name']}</td>
                    <td>${customer.Company}</td>
                    <td>${customer.Country}</td>
                    <td>${customer['Phone 1']}</td>
                    <td>${customer.Email}</td>
                    <td>${customer['Subscription Date']}</td>
                    <td class="actions">
                        <button onclick="openUpdateForm(${customer.Index})">Update</button>
                        <button class="delete" onclick="deleteCustomer(${customer.Index})">Delete</button>
                    </td>
                </tr>`;
                tableBody.innerHTML += row;
            });
        }

        function filterTable() {
            const query = document.getElementById('search-bar').value.toLowerCase();
            // Filter the original `customers` array and store the result in `filteredCustomers`
            filteredCustomers = customers.filter(customer => 
                customer['First Name'].toLowerCase().includes(query) ||
                customer['Last Name'].toLowerCase().includes(query)
            );
            currentPage = 1; // Reset to the first page after filtering
            displayCustomers();
        }

        function prevPage() {
            if (currentPage > 1) {
                currentPage--;
                displayCustomers();
            }
        }

        function nextPage() {
            if (currentPage * rowsPerPage < filteredCustomers.length) {
                currentPage++;
                displayCustomers();
            }
        }

        // Add Customer Form Submission
        document.getElementById('addCustomerForm').addEventListener('submit', function (event) {
            event.preventDefault(); // Prevent default form submission

            const formData = {
                "First Name": document.getElementById('first-name').value,
                "Last Name": document.getElementById('last-name').value,
                "Company": document.getElementById('company').value,
                "City": document.getElementById('city').value,
                "Country": document.getElementById('country').value,
                "Phone 1": document.getElementById('phone').value,
                "Email": document.getElementById('email').value
            };

            fetch('api.php/customers_1000__1_', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                alert('Customer added successfully!');
                showSection('dashboard'); // Return to dashboard
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to add customer.');
            });
        });

        // Open Update Form
        function openUpdateForm(index) {
    console.log("Opening update form for index:", index); // Debugging

    const customer = customers.find(c => String(c.Index) === String(index)); // Ensure type match
    if (!customer) {
        console.error("Customer not found for index:", index);
        return;
    }

    // Fill form with customer data
    document.getElementById('update-index').value = customer.Index;
    document.getElementById('update-first-name').value = customer['First Name'];
    document.getElementById('update-last-name').value = customer['Last Name'];
    document.getElementById('update-company').value = customer.Company;
    document.getElementById('update-country').value = customer.Country;
    document.getElementById('update-phone').value = customer['Phone 1'];
    document.getElementById('update-email').value = customer.Email;
    document.getElementById('update-subscription-date').value = customer['Subscription Date'];

    console.log("Form populated:", customer); // Debugging

    // Show the update form section
    showSection('updateCustomer');
}


        // Update Customer Form Submission
        document.getElementById('updateCustomerForm').addEventListener('submit', function (event) {
            event.preventDefault(); // Prevent default form submission

            const formData = {
                "Index": document.getElementById('update-index').value,
                "First Name": document.getElementById('update-first-name').value,
                "Last Name": document.getElementById('update-last-name').value,
                "Company": document.getElementById('update-company').value,
                "Country": document.getElementById('update-country').value,
                "Phone 1": document.getElementById('update-phone').value,
                "Email": document.getElementById('update-email').value,
                "Subscription Date": document.getElementById('update-subscription-date').value
            };

            fetch(`api.php/customers_1000__1_/${formData.Index}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                alert('Customer updated successfully!');
                showSection('searchCustomer'); // Return to search section
                loadCustomers(); // Reload customers after update
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to update customer.');
            });
        });

        function deleteCustomer(index) {
            fetch(`api.php/customers_1000__1_/${index}`, {
                method: 'DELETE'
            })
            .then(() => {
                alert('Customer deleted successfully!');
                loadCustomers(); // Reload customers after deletion
            })
            .catch(error => console.error('Error deleting customer:', error));
        }
    </script>
</body>
</html>