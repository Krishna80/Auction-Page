<script type="text/javascript">
var header = document.getElementById("navigation");
var hovers = header.getElementsByClassName("hover");
for (var i = 0; i < hovers.length; i++) {
hovers[i].addEventListener("click", function() {
var current = document.getElementsByClassName("active");
current[0].className = current[0].className.replace(" active", "");
this.className += "active";
});
}
</script>