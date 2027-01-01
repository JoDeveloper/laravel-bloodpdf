<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2022 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l1 + 1472) & 0xFFFFFFFF;
$l6 = 0;
$l7 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== $l6))) { goto B13; }
$l6 = $l3;
goto B10;
B13:
$l8 = (namespace\__loadI32($l7));
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) < namespace\__s32(4294967295)))) { goto B10; }
$t3 = namespace\__loadI64($l1 + 1624);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B23; }
$t7 = ((namespace\__loadI328U((((((namespace\__loadI32($l1 + 1616)) + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) + 4294967294) & 0xFFFFFFFF;
if ($t7 === 0) { goto B28; } elseif ($t7 === 1) { goto B27; } else { goto B10; }
B28:
F471::run(($l4 + 24) & 0xFFFFFFFF, $l5, $l8);
$l9 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 88, $l9);
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l4 + 24)));
$l8 = (F1491::run(($l4 + 72) & 0xFFFFFFFF));
if ((($l9 < 1))) { goto B44; }
namespace\f64(($l4 + 72) & 0xFFFFFFFF);
if (((($l8 & 1) === 0))) { goto B10; }
goto B27;
B44:
if (((($l8 & 1) === 0))) { goto B10; }
B27:
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
B23:
break;
}
namespace\f48(485256191, 23);
namespace\__trap();
B10:
$l7 = ((((((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B69; }
$l8 = (namespace\__loadI32($l7));
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) < namespace\__s32(4294967295)))) { goto B69; }
$t18 = namespace\__loadI64($l1 + 1624);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B68; }
$t22 = ((namespace\__loadI328U((((((namespace\__loadI32($l1 + 1616)) + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) + 4294967294) & 0xFFFFFFFF;
if ($t22 === 0) { goto B79; } elseif ($t22 === 1) { goto B67; } else { goto B69; }
B79:
F471::run($l4, $l5, $l8);
$l9 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 64, $l9);
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l4)));
$l8 = (F1491::run(($l4 + 48) & 0xFFFFFFFF));
if ((($l9 < 1))) { goto B95; }
namespace\f64(($l4 + 48) & 0xFFFFFFFF);
if (((($l8 & 1) === 0))) { goto B69; }
goto B67;
B95:
if (($l8 & 1)) { goto B67; }
B69:
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
return;
B68:
namespace\f48(485256191, 74);
namespace\__trap();
B67:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
}
}
