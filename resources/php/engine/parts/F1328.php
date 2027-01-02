<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1328 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 8);
$t0 = namespace\__loadI3216U($l1 + 772);
if (((($l2 & 65535) < $t0))) { goto B15; }
namespace\__zero24($l0);
goto B14;
B15:
$l4 = $l2 & 65535;
$l2 = (F718::run($l1, $l4));
$l5 = (F718::run($l1, (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1))));
if ((($l5 <= $l2))) { goto B28; }
$l4 = $l5;
$l6 = $l2;
if ((namespace\__ltu64(((\is_int($v64 = $l4 - $l6) ? $v64 : namespace\__sub64($l4, $l6))), 10))) { goto B28; }
$l7 = (namespace\__loadI6432U($l1 + 720));
$l8 = (\is_int($v64 = $l7 + $l4) ? $v64 : namespace\__add64($l7, $l4));
$l9 = (namespace\__loadI64($l1 + 48));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B37; }
namespace\__zero24($l0);
goto B14;
B37:
$l1 = (namespace\__loadI32($l1 + 40));
$l4 = (\is_int($v64 = $l7 + $l6) ? $v64 : namespace\__add64($l7, $l6));
if (((namespace\__s32((namespace\__s16_32((F719::run($l1, $l9, $l4)) & 65535))) < namespace\__s32(0)))) { goto B50; }
namespace\__zero24($l0);
goto B14;
B50:
$l2 = (($l9 === 0)) ? 1299584 : $l1;
$l4 = (\is_int($v64 = $l4 + 10) ? $v64 : namespace\__add64($l4, 10));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l4 + 4) ? $v64 : namespace\__add64($l4, 4));
if (((($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B27; }
if (((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B69; }
$l6 = 2;
$l1 = (namespace\f720($l2, $l9, $l4));
$l5 = (namespace\f720($l2, $l9, (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2))));
namespace\__storeI3216((namespace\f69(($l3 + 8) & 0xFFFFFFFF, 2, 3951619271)), $l5);
$l4 = namespace\__add64((($l1 & 1) ? 8 : 6), $l4);
if (($l1 & 8)) { goto B80; }
$l6 = 4;
if (($l1 & 64)) { goto B80; }
$l6 = (($l1 >> (4 & 31)) & 8);
B80:
$l4 = (\is_int($v64 = $l4 + $l6) ? $v64 : namespace\__add64($l4, $l6));
if (($l1 & 32)) { continue 1; }
B69:
break;
}
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 8)));
goto B14;
B28:
namespace\__zero24($l0);
goto B14;
B27:
namespace\f45(1975809635, 86);
namespace\__trap();
B14:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
