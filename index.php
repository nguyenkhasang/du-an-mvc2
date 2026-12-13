<?php

require_once __DIR__ . '/services/bootstrap.php';

$secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
session_start();

$url = $_GET['url'] ?? '/';
if (!is_string($url)) {
    failRequest(400, 'Đường dẫn không hợp lệ.');
}

require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/PostController.php';
require_once __DIR__ . '/controllers/CategoriesController.php';
require_once __DIR__ . '/controllers/UserController.php';

$adminRoutes = ['Dashboard', 'delete-post', 'delete-cate', 'addformpost', 'addpost',
    'updateformpost', 'updatepost', 'formupdatecate', 'updatecate', 'formaddcate', 'addcate',
    'UpRoleMember', 'DowRoleMember', 'delete-member', 'delete-cart', 'controlcart', 'pagepost'];
$profileRoutes = ['InfoUse', 'FormUpdateUser', 'UpdateUser', 'FormUpdatePassUser', 'UpdatePass'];
if (in_array($url, $adminRoutes, true) || in_array($url, $profileRoutes, true)) {
    if (!isset($_SESSION['user']['id'])) {
        header('Location: ' . getUrl('form-login'));
        exit;
    }
    $account = User::find((int) $_SESSION['user']['id']);
    if (!$account) {
        unset($_SESSION['user']);
        header('Location: ' . getUrl('form-login'));
        exit;
    }
    $_SESSION['user']['role'] = (int) $account->role;
    if (in_array($url, $adminRoutes, true) && !in_array((int) $account->role, [1, 2], true)) {
        failRequest(403, 'Bạn không có quyền quản trị.');
    }
}

$writeRoutes = ['login', 'register', 'logout', 'UpdateUser', 'UpdatePass', 'delete-post',
    'delete-cate', 'addpost', 'updatepost', 'updatecate', 'addcate', 'UpRoleMember',
    'DowRoleMember', 'delete-member', 'delete-cart', 'controlcart', 'cart', 'orders'];
if (in_array($url, $writeRoutes, true)) {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        header('Allow: POST');
        failRequest(405, 'Phương thức yêu cầu không hợp lệ.');
    }
    $token = $_POST['csrf_token'] ?? null;
    if (!is_string($token) || !hash_equals(csrfToken(), $token)) {
        failRequest(403, 'Phiên đã hết hạn. Hãy tải lại trang.');
    }
}

$idWrites = ['delete-post', 'delete-cate', 'updatepost', 'updatecate', 'UpRoleMember',
    'DowRoleMember', 'delete-member', 'delete-cart', 'controlcart'];
if (in_array($url, $idWrites, true)
    && !filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
    failRequest(400, 'Mã đối tượng không hợp lệ.');
}

switch ($url) {
 		case '/':
 		$ctl = new HomeController();
 		$ctl->showWeb();
 		break;
 		case 'detail':
 		$ctl = new HomeController();
 		$ctl->detail();
 		break;
 		case 'detailcate':
 		$ctl= new CategoriesController();
 		$ctl->detailCate();
 		break;
 		case 'form-register':
 		$ctl=new UserController();
 		$ctl->formregister();
 		break;
 		case 'register':
 		$ctl= new UserController();
 		$ctl->register();
 		break;
 		case 'form-login':
 		$ctl= new UserController();
 		$ctl->formlogin();
 		break;
 		case 'login':
 		$ctl= new UserController();
 		$ctl->login();
 		break;
 		case 'logout':
 		$ctl = new UserController();
 		$ctl->logout();
 		break;
 		case 'Dashboard':
 		$ctl= new HomeController();
 		$ctl-> Dashboard();
 		break;
 		case 'delete-post':
 		$ctl= new PostController();
 		$ctl-> deletepost();
 		break;
 		case 'delete-cate':
 		$ctl= new CategoriesController();
 		$ctl-> deletecategories();
 		break;
 		case 'addformpost':
 		$ctl= new PostController();
 		$ctl-> addformpost();
 		break;
 		case 'addpost':
 		$ctl= new PostController();
 		$ctl-> addpost();
 		break;
 		case 'updateformpost':
 		$ctl= new PostController();
 		$ctl-> updateformpost();
 		break;
 		case 'updatepost':
 		$ctl= new PostController();
 		$ctl-> updatepost();
 		break;
 		case 'formupdatecate':
 		$ctl=new CategoriesController();
 		$ctl-> formupdatecate();
 		break;
 		case 'updatecate':
 		$ctl=new CategoriesController();
 		$ctl-> updatecate();
 		break;
		case 'formaddcate':
		$ctl=new CategoriesController();
		$ctl-> formaddcate();
		break;
		case 'addcate':
		$ctl=new CategoriesController();
		$ctl-> addcate();
		break;
 		case 'search':
 		$ctl=new HomeController();
 		$ctl-> search();
 		break;
		case 'InfoUse':
		$ctl=new UserController();
		$ctl->infouser();
		break;
		case 'FormUpdateUser':
		$ctl=new UserController();
		$ctl->FormUpdateUser();
		break;
		case 'UpdateUser':
		$ctl=new UserController();
		$ctl->UpdateUser();
		break;
		case 'UpRoleMember':
		$ctl=new UserController();
		$ctl->UpRoleMember();
		break;
		case 'DowRoleMember':
		$ctl=new UserController();
		$ctl->DowRoleMember();
		break;
		case 'delete-member':
		$ctl=new UserController();
		$ctl->DeleteMember();
		break;
		case 'FormUpdatePassUser':
		$ctl=new UserController();
		$ctl->FormUpdatePassUser();
		break;
		case 'UpdatePass':
		$ctl=new UserController();
		$ctl->UpdatePass();
		break;
		case 'cart':
		$ctl=new HomeController();
		$ctl->cart();
		break;
		case 'delete-cart':
		$ctl=new HomeController();
		$ctl->deletecart();
		break;
		case 'controlcart':
		$ctl=new HomeController();
		$ctl->controlcart();
		break;
		case 'pagehome':
		$ctl=new HomeController();
		$ctl->pagehome();
		break;
		case 'pagepost':
		$ctl=new HomeController();
		$ctl->pagepost();
		break;
		case 'orders':
		$ctl=new HomeController();
		$ctl->orders();
		break;
	case 'user-detail': // hien thi chi tiet thong tin 1 user 
						// dua vao id tren url
	break;
	default:
	http_response_code(404);
	echo "Không tìm thấy trang.";
	break;
}
