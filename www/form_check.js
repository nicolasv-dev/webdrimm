function controlForm() {
  var omin = 0;
  var omax = 10;
  var dmin = 0;
  var dmax = 10;
  var smin = 0;
  var smax = 10;
  if (document.getElementById("alphabet").value == "Other")
    if (document.getElementById("alpha_file").value == "") { 
      alert("Alphabet file mandatory!!!");
      return false;
    }
  if (document.getElementById("config_file").value == "") {
    if (document.getElementById("input_file").value == "") {
      alert("Sequence(s) file mandatory!!!");
      return false;
    }
    var order = document.getElementById("order").value;
    if (order == "") {
      alert("Order mandatory!!!");
      return false;
    }
    var orders = order.split(",");
    var o;
    for (o of orders) {
      order = parseInt(o);
      if (isNaN(order)) {
        alert("Order "+o+" not a number!!!");
        return false;
      }
      if (order < omin || order > omax) {
        alert("Order "+order+" out of range!!!");
        return false;
      } 
    }
    var degree = document.getElementById("degree").value;
    if (degree == "") {
      alert("Degree mandatory!!!");
      return false;
    }
    var degrees = degree.split(",");
    var d;
    for (d of degrees) {
      degree = parseInt(d);
      if (isNaN(degree)) {
        alert("Degree "+d+" not a number!!!");
        return false;
      }
      if (degree < dmin || degree > dmax) {
        alert("Degree "+degree+" out of range!!!");
        return false;
      } 
    }
    if (document.getElementById("SpM").checked) {
      var s = document.getElementById("segments").value;
      if (s == "") {
        alert("Number of segments mandatory!!!");
        return false;
      }
      var seg = parseInt(s);
      if (isNaN(seg)) {
        alert("Number of segments "+s+" not a number!!!");
        return false;
      }
      if (seg < smin || seg > smax) {
        alert("Number of segments "+s+" out of range!!!");
        return false;
      } 
    }
  }
  
  if (document.getElementById("l").checked && document.getElementById("l_file").value == "") {
    alert("Sequence file for Log-likelihood mandatory!!!");
    return false;
  } 
  
  if (document.getElementById("aic").checked && document.getElementById("aic_file").value == "") {
    alert("Sequence file for AIC mandatory!!!");
    return false;
  } 
  
  if (document.getElementById("bic").checked && document.getElementById("bic_file").value == "") {
    alert("Sequence file for BIC mandatory!!!");
    return false;
  }
   
  if (document.getElementById("slaw").checked) {
    var slaw_in = document.getElementById("slaw_in").value; 
    if (slaw_in == "") {
      alert("In value for stationary law is mandatory!!!");
      return false;
    }
    var slaw_out = document.getElementById("slaw_out").value; 
    if (slaw_out == "") {
      alert("Out value for stationary law is mandatory!!!");
      return false;
    }
  } 
   
  if (document.getElementById("sdist").checked) {
    var sdist_in = document.getElementById("sdist_in").value; 
    if (sdist_in == "") {
      alert("In value for distributions is mandatory!!!");
      return false;
    }
    var sdist_out = document.getElementById("sdist_out").value; 
    if (sdist_out == "") {
      alert("Out value for distributions is mandatory!!!");
      return false;
    }
  } 
   
  if (document.getElementById("R").checked) {
    var R_in = document.getElementById("R_in").value; 
    if (R_in == "") {
      alert("In value for reliability is mandatory!!!");
      return false;
    }
    var R_out = document.getElementById("R_out").value; 
    if (R_out == "") {
      alert("Out value for reliability is mandatory!!!");
      return false;
    }
    var R_ws = document.getElementById("R_ws").value; 
    if (R_ws == "") {
      alert("Working states value for reliability is mandatory!!!");
      return false;
    }
  } 
   
  if (document.getElementById("A").checked) {
    var A_in = document.getElementById("A_in").value; 
    if (A_in == "") {
      alert("In value for availability is mandatory!!!");
      return false;
    }
    var A_out = document.getElementById("A_out").value; 
    if (A_out == "") {
      alert("Out value for availability is mandatory!!!");
      return false;
    }
    var A_ws = document.getElementById("A_ws").value; 
    if (A_ws == "") {
      alert("Working states value for availability is mandatory!!!");
      return false;
    }
  } 
   
  if (document.getElementById("M").checked) {
    var M_in = document.getElementById("M_in").value; 
    if (M_in == "") {
      alert("In value for maintainability is mandatory!!!");
      return false;
    }
    var M_out = document.getElementById("M_out").value; 
    if (M_out == "") {
      alert("Out value for maintainability is mandatory!!!");
      return false;
    }
    var M_ws = document.getElementById("M_ws").value; 
    if (M_ws == "") {
      alert("Working states value for maintainability is mandatory!!!");
      return false;
    }
  } 
   
  if (document.getElementById("lb").checked) {
    var lb_in = document.getElementById("lb_in").value; 
    if (lb_in == "") {
      alert("In value for BMP-failure rate is mandatory!!!");
      return false;
    }
    var lb_out = document.getElementById("lb_out").value; 
    if (lb_out == "") {
      alert("Out value for BMP-failure rate is mandatory!!!");
      return false;
    }
    var lb_ws = document.getElementById("lb_ws").value; 
    if (lb_ws == "") {
      alert("Working states value for BMP-failure rate is mandatory!!!");
      return false;
    }
  } 
   
  if (document.getElementById("r").checked) {
    var r_in = document.getElementById("r_in").value; 
    if (r_in == "") {
      alert("In value for RG-failure rate is mandatory!!!");
      return false;
    }
    var r_out = document.getElementById("r_out").value; 
    if (r_out == "") {
      alert("Out value for RG-failure rate is mandatory!!!");
      return false;
    }
    var r_ws = document.getElementById("r_ws").value; 
    if (r_ws == "") {
      alert("Working states value for RG-failure rate is mandatory!!!");
      return false;
    }
  } 
   
  if (document.getElementById("simu").checked) {
    var nbsimu = document.getElementById("nbsimu").value; 
    if (nbsimu == "") {
      alert("Number of simulated sequences is mandatory!!!");
      return false;
    }
  } 
   
}
