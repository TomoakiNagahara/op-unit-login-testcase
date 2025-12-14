<?php
/**	op-unit-login-testcase:/index.php
 *
 * @created     2025-12-10
 * @license     Apache-2.0
 * @package     op-unit-login
 * @subpackage  testcase
 * @copyright   (C) 2025 Tomoaki Nagahara
 */

/**	Declare strict type
 *
 */
declare(strict_types=1);

/**	Namespace
 *
 */
namespace OP;

//	...
D('isLoggedin', OP()->Unit('Login')->isLoggedin() );

//	...
OP()->Unit('Login')->Auto();

//	...
D( OP()->Unit('Login')->Info() );
