<h1>Setup Forum</h1>
<ul><?php foreach($checks as $c): ?><li><?=e($c[0])?> <?= $c[1]?'OK':'FAIL' ?></li><?php endforeach; ?></ul>
<form method='post' action='/setup'>
<input name='forum_name' placeholder='Forum name'><br>
<input name='username' placeholder='Admin username'><br>
<input name='email' placeholder='Admin email'><br>
<input name='password' type='password' placeholder='Password'><br>
<button>Installa</button></form>
