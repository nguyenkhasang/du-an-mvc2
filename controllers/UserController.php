<?php
require_once'./models/Post.php';
require_once'./models/Categories.php';
require_once'./models/Use.php';
class UserController
{
	function infouser()
	{
		$user = $_SESSION['user'];
		$id = $user['id'];
		$InfoUser= User::Where(['id','=',$id])->first();

		include_once ('views/auth/infouse.php');
	}
	function logout()
	{
		session_destroy();
				header('location:'.getUrl('/'));
	}
	function formregister()
	{
		include_once ('views/auth/form-auth.php');
	}
	function register()
	{
		$name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
		$email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
		$password = $_POST['password'] ?? null;
		if ($name === '' || strlen($name) > 255 || strlen($email) > 60 || !filter_var($email, FILTER_VALIDATE_EMAIL)
			|| !is_string($password) || strlen($password) < 12 || strlen($password) > 72 || str_contains($password, chr(0))
			|| $password !== ($_POST['confirm'] ?? null)) {
			failRequest(400, 'Nhập email hợp lệ và mật khẩu từ 12 đến 72 ký tự trùng với ô xác nhận.');
		}
		if (User::where(['email', '=', $email])->first()) {
			failRequest(409, 'Không thể đăng ký với địa chỉ email này.');
		}
		$password = password_hash($password, PASSWORD_DEFAULT);
		(new User())->insert(compact('name', 'email', 'password') + ['role' => 0, 'avatar' => '', 'phone' => '', 'address' => '']);
		header('Location: ' . getUrl('form-login'));
	}

	function formlogin()
	{
		$standaloneLogin = true;
		include 'views/auth/login.php';
	}

	function login()
	{
		$email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
		$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
		$user = User::where(['email', '=', $email])->first()[0] ?? null;
		if (!$user || !$this->verifyPassword($password, $user->password)) {
			header('Location: ' . getUrl('form-login?msg=' . rawurlencode('Thông tin đăng nhập chưa đúng.')));
			return;
		}
		if (password_needs_rehash($user->password, PASSWORD_DEFAULT)) {
			(new User())->update(['id' => $user->id, 'password' => password_hash($password, PASSWORD_DEFAULT)]);
		}
		session_regenerate_id(true);
		$_SESSION['user'] = [
			'id' => $user->id, 'email' => $user->email, 'avatar' => $user->avatar,
			'role' => $user->role, 'phone' => $user->phone, 'address' => $user->address, 'name' => $user->name,
		];
		header('Location: ' . getUrl(in_array((int) $user->role, [1, 2], true) ? 'Dashboard' : '/'));
	}

	private function verifyPassword($password, $hash)
	{
		if ($password === '' || strlen($password) > 72 || str_contains($password, chr(0))) {
			return false;
		}
		return password_verify($password, $hash)
			|| (preg_match('/^[a-f0-9]{32}$/D', $hash) && hash_equals($hash, md5($password)));
	}

	function FormUpdateUser()
	{
		$user = $_SESSION['user'];
		$userid= $_GET['id'];
		if ($userid != $user['id']) {
			echo '<h1> LỖI XÁC THỰC</h1>';die;
		}
		$InfoUser= User::Where(['id','=',$userid])->first();
		include_once ('views/auth/FormUpdateUser.php');
	}
	function UpdateUser()
	{
		$user = $_SESSION['user'];
		$author = $user['email'];
		$id = $user['id'];
		$name = $_POST['name'];
		$phone = $_POST['phone'];
		$address = $_POST['address'];
		$avatar = saveUploadedImage($_FILES['avatar'] ?? null) ?? User::find($id)->avatar;
		$model = new User();
		$model->update(compact('id','name', 'phone', 'address', 'avatar'));
		

		header('location:'.getUrl('InfoUse'));
	}
	function UpRoleMember()
	{
		$id = $_POST['id'];
		// print_r($id);die;
		$member= User::Where(['id', '=', $id])->first();
		$target = $member[0] ?? null;
		if (!$target) {
			failRequest(404, 'Không tìm thấy tài khoản.');
		}
		$role = (int) $target->role;
		//  print_r($member[0]);die;
		if ((int) $_SESSION['user']['role'] !== 2 || $role !== 0) {
			echo 'member đã là mod không thể up role <br> <li><a style="color: #28a745;" class="dropdown-item" href="Dashboard">Dashboard</a></li>';die;
		}
		$id = $_POST['id'];
		$role= $role + 1;
		$model = new User();
		$model->update(compact('id', 'role'));
		header('location:'.getUrl('Dashboard?tab=3'));
		  

	}
	function DowRoleMember()
	{
		$id = $_POST['id'];
		$member= User::Where(['id', '=', $id])->first();
		$target = $member[0] ?? null;
		if (!$target) {
			failRequest(404, 'Không tìm thấy tài khoản.');
		}
		$role = (int) $target->role;
		if($role == 0) {
			echo 'member đã là thành viên không thể dow role <br> <li><a style="color: #28a745;" class="dropdown-item" href="Dashboard">Dashboard</a></li>';die;
		}
		$user = $_SESSION['user'];
		$RoleUser=$user['role'];
		if($role >= $RoleUser) {
			echo 'bạn không thể dow role này <br> <li><a style="color: #28a745;" class="dropdown-item" href="Dashboard">Dashboard</a></li>';die;
		}
		$id = $_POST['id'];
		$role= $role - 1;
		$model = new User();
		$model->update(compact('id', 'role'));
		header('location:'.getUrl('Dashboard?tab=3'));
	}
	function DeleteMember()
	{
		$id = $_POST['id'];
		$member= User::Where(['id', '=', $id])->first();
		$target = $member[0] ?? null;
		if (!$target) {
			failRequest(404, 'Không tìm thấy tài khoản.');
		}
		$role = (int) $target->role;
		$user = $_SESSION['user'];
		$RoleUser=$user['role'];
		if($role >= $RoleUser) {
			echo 'bạn không thể xóa tài khoản này <br> <li><a style="color: #28a745;" class="dropdown-item" href="Dashboard">Dashboard</a></li>';die;
		}
		$deleteuser = User::find($id);
		$deleteuser->deletes();
		header('location:'.getUrl('Dashboard?tab=3'));

	}
	function FormUpdatePassUser()
	{
		$user = $_SESSION['user'];
		$id = $user['id'];
		include_once ('views/auth/UpdatePass.php');
	}
	function UpdatePass()
	{
		$id = (int) $_SESSION['user']['id'];
		$old = $_POST['password'] ?? null;
		$new = $_POST['newpassword'] ?? null;
		$member = User::find($id);
		if (!$member || !is_string($old) || !$this->verifyPassword($old, $member->password)) {
			failRequest(403, 'Mật khẩu hiện tại chưa đúng.');
		}
		if (!is_string($new) || strlen($new) < 12 || strlen($new) > 72 || str_contains($new, chr(0))
			|| $new !== ($_POST['confirm'] ?? null)) {
			failRequest(400, 'Mật khẩu mới phải từ 12 đến 72 ký tự và trùng với ô xác nhận.');
		}
		(new User())->update(['id' => $id, 'password' => password_hash($new, PASSWORD_DEFAULT)]);
		session_regenerate_id(true);
		header('Location: ' . getUrl('InfoUse'));
	}


}
?>