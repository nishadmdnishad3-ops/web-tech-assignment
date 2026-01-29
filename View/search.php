<!DOCTYPE html>
<html>
<head>
    <title>Search Product</title>
</head>
<body onload="search()">

<fieldset style="width:400px;">
    <legend><b>SEARCH</b></legend>

    <input type="text" id="key" onkeyup="search()">
    <button type="button" onclick="search()">Search By Name</button>

    <hr>

    <div id="result"></div>
</fieldset>

<script>
function search() {
    let key = document.getElementById("key").value;

    let xhr = new XMLHttpRequest();
    xhr.open("GET", "searchAjax.php?key=" + key, true);

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            document.getElementById("result").innerHTML = xhr.responseText;
        }
    };

    xhr.send();
}
</script>

</body>
</html>
