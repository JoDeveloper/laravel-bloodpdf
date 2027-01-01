<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2334 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__zero24($l4 + 56);
$l5 = $l3 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B22; }
$l6 = (namespace\__loadI32($l1));
if ((($l5 === 0))) { goto B30; }
if ((($l6 === 65039))) { goto B29; }
B30:
$l7 = (F79::run($l0, $l6));
if (($l7 & 65535)) { goto B36; }
if (((((int)(((namespace\__loadI64($l4 + 72)) === 0))) === 0))) { goto B21; }
goto B19;
B36:
$l3 = (namespace\f74(($l4 + 56) & 0xFFFFFFFF, 28, 2649095989));
namespace\__storeI64($l3 + 4, 0);
namespace\__storeI32($l3, $l6);
namespace\__storeI64($l3 + 12, 0);
namespace\__storeI32($l3 + 22, 0);
namespace\__storeI3216($l3 + 20, $l7);
namespace\__storeI3216($l3 + 26, 0);
B29:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
B22:
if ((((namespace\__loadI64($l4 + 64)) !== 1))) { goto B60; }
$l3 = (namespace\__loadI32($l4 + 56));
$l1 = (namespace\__loadI3216U($l3 + 20));
if (((((int)(((namespace\__loadI64($l4 + 72)) === 0))) === 0))) { goto B20; }
goto B18;
B60:
namespace\__storeI32($l4 + 52, 1667460464);
$l8 = (namespace\__loadI6432U($l0 + 736));
$t16 = namespace\__loadI32($l0 + 40);
$l9 = (namespace\__loadI64($l0 + 48));
$l7 = (($l9 === 0)) ? 1299392 : $t16;
$l2 = (namespace\__loadI6432U($l0 + 728));
$t19 = namespace\__loadI6432U($l0 + 732);
$l10 = (\is_int($v64 = $l2 + $t19) ? $v64 : namespace\__add64($l2, $t19));
F862::run(($l4 + 24) & 0xFFFFFFFF, $l7, $l9, $l2, $l10, 1145457748, ($l4 + 52) & 0xFFFFFFFF, 1);
$l2 = (namespace\__loadI64($l4 + 32));
$l11 = (namespace\__loadI32($l4 + 24));
$l1 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B93; }
$t23 = namespace\__loadI64($l0 + 576);
$l3 = (namespace\__loadI3216U($l1));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { goto B98; }
$l6 = (namespace\__loadI32((((namespace\__loadI32($l0 + 568)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l5 = $l6 >> (16 & 31);
if ((($l5 >= ($l6 & 65535)))) { goto B98; }
$t29 = namespace\__loadI64($l0 + 552);
$l6 = (($l5 * 5) & 0xFFFFFFFF);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t29 ^ \PHP_INT_MIN)))) { goto B91; }
if ((((((namespace\__loadI328U((((namespace\__loadI32($l0 + 544)) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 3)) << (24 & 31)) & 0xFFFFFFFF) !== 67108864))) { goto B98; }
$l12 = (namespace\__loadI64($l4 + 64));
$l13 = $l12 << (6 & 63);
$l13 = (((4096 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : 4096;
namespace\__storeI32($l4 + 20, (((2048 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? 131072 : (((((($l13 ^ \PHP_INT_MIN) < (131072 ^ \PHP_INT_MIN))) ? $l13 : 131072) & 0xFFFFFFFF)));
$t35 = namespace\__loadI6432U($l0 + 740);
$l12 = (((($l12 ^ \PHP_INT_MIN) < (512 ^ \PHP_INT_MIN))) ? $l12 : 512) << (3 & 63);
F1909::run($l4, $l0, $l7, $l9, $l10, $l8, (\is_int($v64 = $t35 + $l8) ? $v64 : namespace\__add64($t35, $l8)), $l3, 0, 0, 0, (((64 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : 64, ($l4 + 20) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4)) !== 0))) { goto B92; }
B98:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 2) & 0xFFFFFFFF;
continue 1;
}
B93:
if ((((namespace\__loadI64($l4 + 40)) === 0))) { goto B135; }
namespace\f85($l11);
B135:
if ((((namespace\__loadI64($l4 + 72)) === 0))) { goto B19; }
goto B21;
B92:
if ((((namespace\__loadI64($l4 + 40)) === 0))) { goto B146; }
namespace\f85($l11);
B146:
if ((((namespace\__loadI64($l4 + 64)) !== 1))) { goto B90; }
$l3 = (namespace\__loadI32($l4 + 56));
$l1 = (namespace\__loadI3216U($l3 + 20));
$t48 = namespace\__loadI3216U($l0 + 772);
$l1 = (($l1 < $t48)) ? $l1 : 0;
if (((((int)(((namespace\__loadI64($l4 + 72)) === 0))) === 0))) { goto B20; }
goto B18;
B91:
namespace\f48(1324547994, 110);
namespace\__trap();
B90:
if ((((namespace\__loadI64($l4 + 72)) === 0))) { goto B19; }
B21:
$l1 = 0;
$l3 = (namespace\__loadI32($l4 + 56));
B20:
namespace\f85($l3);
goto B18;
B19:
$l1 = 0;
B18:
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l1;
}
}
