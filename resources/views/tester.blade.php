<html>
    <head></head>
    <body>
        <div id="tester"></div>
        <script type="text/javascript">
            var date = new Date();
            document.getElementById('tester').innerHTML = date.toLocaleDateString('en-US');
        </script>
    </body>
</html>
