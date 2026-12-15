<!DOCTYPE html>
<html>
    <head><title>fetching data from database</title></head>
    <body>
<table border = 1 cellpadding = 10>
    <tr><th>Fname</th><th>Lname</th></tr>
    <tbody id="data"></tbody>
</table>
<script>
    var ajax=new XMLHttpRequest();
    var method="GET";
    var url="data.php";
    var asynchronous=true;
    ajax.open(method,url,asynchronous);
    ajax.send();
    ajax.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200){
            var data = JSON.parse(this.responseText);
            console.log(data);
            var html="";
            for(var a=0;a<data.length;a++){
                var fn=data[a].storeName;
                var ln=data[a].storeID;

                html+="<tr>";
                html+="<td>"+fn+"</td>";
                html+="<td>"+ln+"</td>";
                html+="</tr>";
            }
            document.getElementById("data").innerHTML=html;
        }
    }
</script>
</body>
</html>