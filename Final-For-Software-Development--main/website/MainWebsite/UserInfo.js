const crypto = require ('crypto');
var password = document.getElementById("newpass").value;


function createNewHash(password){
  const hash = crypto.createHash('sha256');
  hash.update(password);
  return hash.digest('hex');
}

// Just for testing
function printHash(){
  var hashValue = createNewHash(password);
  alert("Hashed Value: " + hashValue);
  //var val = confirm("Is this hashed?" + hashValue);
  /*if (val == true){
    console.log("Yay!");
    return true;
  }
  else {
    console.log("Darn!");
    return false;
  }*/
  //console.log(hashValue);
}