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
						<span style="color: #ec2127">JOB</span>
						<span style="color : #fcef08">FAIR</span>
					</h1>
					<h4 style="color : #fff;" id="id-company-text">&copy; Magnus Eventus Inc. 2010</h4>
				</td>
			</tr>
			<tr>
				<td style="border : 1px solid #394557; padding: 10px; font-family:calibri;">
					<p>Hello <strong>{{ $user->name }}</strong>,</p>
					<p>
						Thank you for considering Magnus Job Fair as your job portal. 
						We received your Job Application on our social media site. Kindly <a href="https://magnusjobfair.com/account/activate/{{ $user->activation_token }}">click the link </a> to activate your application!
						Once logged in, please create your profile as it will serve as your Resume for all your job applications. 
						Moreover, expect a call from our Career Manager in order to find the job that is suited for you. 
						We are continuing to improve our Magnus Job Fair system to make jobseeker’s applications easy and safe. 
						Feel free to reach out to us if you have any questions email: applicantsupport1@magnusjobfair.com
					</p>

					<br><br>
					<p>Be safe always, </p>
					<p>Magnus Eventus Inc.</p>
				</td>
			</tr>
		</table>
	</div>
	<table>
		<tr></tr>
	</table>
</body>
</html>