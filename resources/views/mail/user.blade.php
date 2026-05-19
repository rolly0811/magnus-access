<html>
<head>
	<title>Magnus Job Fair - Account Activation</title>
	<style type="text/css">
		.theme-red {
			    color: #ec2127 !important;
			}
		.theme-yellow {
		    color: #fcef08 !important;
		}
		.white {
			color : #fff;
		}
	</style>
</head>
<body>
	<div style="width: 500px;">
		<table width="100%">
			<tr>
				<td style="background : #394557; text-align: center; padding: 10px; font-family:calibri;">
					<h1>
						<img src="https://magnusjobfair.com/template/images/square-logo.png" width="60px" height="60px" style="vertical-align:middle;">
						<span style="color: #ec2127">MAGNUS</span>
						<span style="color: #ec2127">JOB</span>
						<span style="color : #fcef08">FAIR</span>
					</h1>
					<h4 style="color : #fff;" id="id-company-text">&copy; Magnus Eventus Inc. 2010</h4>
				</td>
			</tr>
			<tr>
				<td style="border : 1px solid #394557; padding: 10px; font-family:calibri;">
					<p>Hello <strong>{{ $user->name }}</strong>,</p>
					<p>Please activate your <a href="https://access.magnusjobfair.com">Magnus Job Fair</a> account and set your password by clicking <a href="https://access.magnusjobfair.com/account/activate/{{ $user->id }}">This Link.</a></p>
					<br>
					<p>Thank you,<br>Magnus Eventus Inc.</p>
				</td>
			</tr>
		</table>
	</div>
	<table>
		<tr></tr>
	</table>
</body>
</html>