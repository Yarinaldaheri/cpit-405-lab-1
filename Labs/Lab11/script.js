async function getData() {
  try {
    
    const response = await fetch("data.php");

    
    if (!response.ok) {
      throw new Error("Request failed");
    }

    
    const data = await response.json();

    
    console.log(data);

    
    let rows = "";

    for (const student of data) {
      rows += "<tr><td>" + student.Name + "</td><td>" + student.Total + "</td></tr>";
    }

    document.getElementById("tableBody").innerHTML = rows;

    document.getElementById("message").innerText =
      "Open the Console (F12) to see the JSON data.";

  } catch (error) {
    document.getElementById("message").innerText =
      "Could not load the data. This page needs a PHP server.";

    console.log(error);
  }
}

getData();
