<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer API Test</title>
</head>
<body>
    <h1>Customer API Test</h1>

    <h2>Add Customer</h2>
    <form id="addCustomerForm">
        <label for="first-name">First Name:</label>
        <input type="text" id="first-name" name="first-name" required><br><br>
        <label for="last-name">Last Name:</label>
        <input type="text" id="last-name" name="last-name" required><br><br>
        <label for="company">Company:</label>
        <input type="text" id="company" name="company" required><br><br>
        <label for="city">City:</label>
        <input type="text" id="city" name="city" required><br><br>
        <label for="country">Country:</label>
        <input type="text" id="country" name="country" required><br><br>
        <label for="phone">Phone 1:</label>
        <input type="text" id="phone" name="phone" required><br><br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>
        <button type="submit">Add Customer</button>
    </form>

    <h2>Search Customer by Index</h2>
    <form id="searchCustomerForm">
        <label for="index">Index:</label>
        <input type="number" id="index" name="index" required><br><br>
        <button type="submit">Search</button>
    </form>

    <h2>Search Result</h2>
    <div id="searchResult"></div>

    <h2>Update Customer</h2>
    <form id="updateCustomerForm">
        <label for="update-index">Index:</label>
        <input type="number" id="update-index" name="update-index" required><br><br>
        <label for="update-first-name">First Name:</label>
        <input type="text" id="update-first-name" name="update-first-name"><br><br> 
        <label for="update-last-name">Last Name:</label>
        <input type="text" id="update-last-name" name="update-last-name"><br><br>  
        <label for="update-company">Company:</label>
        <input type="text" id="update-company" name="update-company"><br><br>      
        <label for="update-city">City:</label>
        <input type="text" id="update-city" name="update-city"><br><br>
        <label for="update-country">Country:</label>
        <input type="text" id="update-country" name="update-country"><br><br>
        <label for="update-phone">Phone 1:</label>
        <input type="text" id="update-phone" name="update-phone"><br><br>
        <label for="update-phone2">Phone 2:</label>
        <input type="text" id="update-phone2" name="update-phone2"><br><br>
        <label for="update-email">Email:</label>
        <input type="email" id="update-email" name="update-email"><br><br>
        
        <button type="submit">Update Customer</button>
    </form>


    <h2>Delete Customer</h2>
    <form id="deleteCustomerForm">
        <label for="delete-index">Index:</label>
        <input type="number" id="delete-index" name="delete-index" required><br><br>
        <button type="submit">Delete Customer</button>
    </form>

    <script>
        // Create Customer
        document.getElementById('addCustomerForm').addEventListener('submit', function(event) {
            event.preventDefault();
            const formData = new FormData(this);
            const customerData = {
                "First Name": formData.get('first-name'),
                "Last Name": formData.get('last-name'),
                "Company": formData.get('company'),
                "City": formData.get('city'),
                "Country": formData.get('country'),
                "Phone 1": formData.get('phone'),
                "Email": formData.get('email')
            };

            fetch('api.php/customers_1000__1_', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(customerData)
            })
            .then(response => response.json())
            .then(data => {
                alert(`Customer added successfully!\nIndex: ${data.Index}\nSubscription Date: ${data["Subscription Date"]}`);
            })
            .catch(error => console.error('Error:', error));
        });


        // Read (Search) Customer
        document.getElementById('searchCustomerForm').addEventListener('submit', function(event) {
            event.preventDefault();
            const index = document.getElementById('index').value;

            fetch(`api.php/customers_1000__1_/${index}`)
            .then(response => response.json())
            .then(data => {
                const resultDiv = document.getElementById('searchResult');
                if (data.error) {
                    resultDiv.innerHTML = `<p>Error: ${data.error}</p>`;
                } else {
                    resultDiv.innerHTML = `
                        <p><strong>Index:</strong> ${data.Index}</p>
                        <p><strong>First Name:</strong> ${data['First Name']}</p>
                        <p><strong>Last Name:</strong> ${data['Last Name']}</p>
                        <p><strong>Company:</strong> ${data.Company}</p>
                        <p><strong>City:</strong> ${data.City}</p>
                        <p><strong>Country:</strong> ${data.Country}</p>
                        <p><strong>Phone 1:</strong> ${data['Phone 1']}</p>
                        <p><strong>Phone 2:</strong> ${data['Phone 2']}</p>
                        <p><strong>Email:</strong> ${data.Email}</p>
                        <p><strong>Subscription Date:</strong> ${data['Subscription Date']}</p>
                    `;
                }
            })
            .catch(error => console.error('Error:', error));
        });


        // Update Customer (PUT)
        document.getElementById('updateCustomerForm').addEventListener('submit', function(event) {
            event.preventDefault();
                
            const index = document.getElementById('update-index').value;
                
            const updateData = {};
            const firstName = document.getElementById('update-first-name').value;
            const lastName = document.getElementById('update-last-name').value;
            const company = document.getElementById('update-company').value;
            const city = document.getElementById('update-city').value;
            const country = document.getElementById('update-country').value;
            const phone = document.getElementById('update-phone').value;
            const phone2 = document.getElementById('update-phone2').value;
            const email = document.getElementById('update-email').value;

        // Only include fields that have values (don't send empty fields)
            if (firstName) updateData["First Name"] = firstName;
            if (lastName) updateData["Last Name"] = lastName;
            if (company) updateData["Company"] = company;
            if (city) updateData["City"] = city;
            if (country) updateData["Country"] = country;
            if (phone) updateData["Phone 1"] = phone;
            if (phone2) updateData["Phone 2"] = phone2;
            if (email) updateData["Email"] = email;

            if (Object.keys(updateData).length === 0) {
                alert("No fields to update!");
                return;
                }

            fetch(`api.php/customers_1000__1_/${index}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(updateData)
            })
            .then(response => response.json())
            .then(data => alert(data.message))
            .catch(error => console.error('Error:', error));
        });


        // Delete Customer
        document.getElementById('deleteCustomerForm').addEventListener('submit', function(event) {
            event.preventDefault();
            const index = document.getElementById('delete-index').value;

            fetch(`api.php/customers_1000__1_/${index}`, { method: 'DELETE' })
            .then(response => response.json())
            .then(data => alert(data.message))
            .catch(error => console.error('Error:', error));
        });
    </script>
</body>
</html>
