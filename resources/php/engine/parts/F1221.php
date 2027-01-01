<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1221 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
if ((($l3 > 15))) { goto B12; }
if ((((namespace\__loadI328U($l2 + 102)) !== 3))) { goto B16; }
$l5 = (namespace\__loadI3216U($l2 + 100));
if (((($l5 & 65535) === 0))) { goto B16; }
$l3 = ($l0 + 2776) & 0xFFFFFFFF;
$l6 = (namespace\__loadI6432U($l2 + 96));
$l7 = $l5 & 65535;
$l8 = (\is_int($v64 = $l6 + $l7) ? $v64 : namespace\__add64($l6, $l7));
F1222::run($l4, $l3, (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1)));
$t6 = namespace\__loadI32($l4 + 280);
$l9 = (F1223::run($l1, $t6, 0, 0, 400, 0, 8230));
namespace\f325(0, 0, 0);
$t8 = namespace\__loadF64($l4 + 232);
$t9 = namespace\__loadF64($l4 + 216);
$t10 = namespace\__loadF64($l4 + 256);
$t11 = namespace\__loadF64($l4 + 224);
$l1 = (F127::run($l1, $l3, $l9, 1235288, $t8, ($l4 + 293) & 0xFFFFFFFF, $t9 + $t10, $t11, 0.0, 0.0, 1, 0, 0, 0));
F126::run($l4);
$l10 = $l1;
if ((($l8 === $l10))) { goto B42; }
$l1 = (namespace\__loadI32($l0 + 2992));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B41; }
$t16 = F1160::run($l3, $l6);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B42:
$l3 = (($l5 & 65535) + 1) & 0xFFFFFFFF;
if (((($l3 & 65535) === $l3))) { goto B15; }
namespace\f45(476220614, 85);
namespace\__trap();
B41:
$t18 = F1160::run($l3, $l10);
namespace\__storeI32($l2 + 96, $l1);
$l3 = (($l5 & 65535) + 1) & 0xFFFFFFFF;
if (((($l3 & 65535) === $l3))) { goto B15; }
namespace\f45(476220614, 121);
namespace\__trap();
B16:
$l11 = ($l3 + 1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l2 + 40));
$l3 = namespace\__mul32((($l6 & 0xFFFFFFFF)), 104);
$l9 = (namespace\__loadI32($l2 + 32));
$l7 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l7 === 0))) === 0))) { goto B81; }
$l5 = 0;
goto B12;
B81:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B87; }
if ((((namespace\__loadI64($l2 + 48)) !== 0))) { goto B91; }
namespace\__store24($l4 + 312, 0, $l6, $l9);
namespace\f519(($l4 + 312) & 0xFFFFFFFF, $l6, $l6, 952441229);
$l9 = (namespace\__loadI32($l4 + 312));
$l6 = (namespace\__loadI64($l4 + 320));
namespace\__store24($l2 + 32, (namespace\__loadI64($l4 + 328)), $l6, $l9);
B91:
$l5 = 1;
$l3 = ($l3 + 4294967192) & 0xFFFFFFFF;
if (((F1221::run($l0, $l1, ($l9 + $l3) & 0xFFFFFFFF, $l11)) & 1)) { goto B12; }
continue 1;
B87:
break;
}
namespace\f48(476220614, 152);
namespace\__trap();
B15:
namespace\__storeI3216($l2 + 100, $l3);
$l5 = 1;
B12:
$__bloodpdfEngineG0 = ($l4 + 336) & 0xFFFFFFFF;
return $l5;
}
}
