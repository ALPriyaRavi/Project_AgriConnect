<!DOCTYPE html>
<html>
<head>
    <title>crud</title>

    <style> 

        td,thead{
            box-shadow: 1px 1px 1px 1px #ebe7e7;
        }
        a{
            text-decoration:none;
        }
        
    </style>
</head>
<body>

<h2>User List</h2>

<table  cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            
            <th>Age</th>
            <th>Qualification</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody id="tableData">


    </tbody>
</table>

<script>
function loadData() {

    fetch("getdata.php")
    .then(res => res.json())
    .then(data => {
       
        let rows = "";
      data.forEach(user => {
            rows += `
            <tr>
                <td id="${user.student_id}">${user.student_id}</td>
                <td id="name${user.student_id}" >${user.student_name}</td>
                <td id="age${user.student_id}" >${user.age}</td>
                <td id="qualification${user.student_id}" >${user.qualification}</td>
                <td >
                    <button ><a href="conduct_form.php?value=${user.student_id}" >EDIT </a></button>
                    <button onclick="deleteUser(${user.student_id})">Delete</button>
                </td>
            </tr>`;
        });
        
        document.getElementById("tableData").innerHTML = rows;
    });
}

function updateUser(student_id) {
    alert(student_id);
    let name = document.getElementById("name"+student_id).value;
    let age = document.getElementById("age"+student_id).value;

    fetch("update.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `id=${student_id}&name=${student_name}&age=${age}`
    }).then(() => loadData());
}

function deleteUser(student_id) {  

    fetch("delete_data.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `id=${student_id}`
    }).then(() => loadData());
}
/*
document.querySelectorAll("button").forEach(btn => {
  btn.addEventListener("click", function () {
    console.log(this.id);
  });
});
*/
loadData();
</script>

</body>
</html>