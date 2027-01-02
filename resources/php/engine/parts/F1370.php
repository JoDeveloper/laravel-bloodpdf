<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1370 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
if ((!(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B9; }
$l1 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l1 === 0))) { goto B12; }
$l5 = (namespace\__loadI64($l0 + 16));
$t3 = namespace\__loadI64($l0 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
if ((!namespace\__ltu64($l1, (($l6) ? (((($l5 >> 56) & 255)) & 31) : $t3)))) { goto B9; }
$t5 = namespace\__loadI32($l0);
$l6 = ($l6) ? $l0 : $t5;
$l7 = ($l6 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7)) !== 45))) { goto B9; }
$l6 = (namespace\__loadI328S((($l6 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l8 = ($l6 + 4294967287) & 0xFFFFFFFF;
if (((($l8 & 255) >= 37))) { goto B28; }
$l4 = (((namespace\__shru64(68727865347, ($l8 & 255))) & 0xFFFFFFFF)) ^ 1;
goto B9;
B28:
if (((((($l6 + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B37; }
$l0 = (namespace\__loadI328S((($l7 + 4294967295) & 0xFFFFFFFF)));
if (((((($l0 + 4294967248) & 0xFFFFFFFF) & 255) < 10))) { goto B40; }
if (((((($l0 + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B40; }
if ((($l0 === 45))) { goto B40; }
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < namespace\__s32(0)))) { goto B40; }
if (((((($l0 + 4294967199) & 0xFFFFFFFF) & 255) > 25))) { goto B9; }
B40:
$l4 = 1;
goto B9;
B37:
$l4 = 1;
if (((($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) > namespace\__s32(4294967295)))) { goto B9; }
F155::run($l3, $l0, $l1);
$l4 = (int)(((namespace\__loadI32($l3)) !== 8288));
goto B9;
B12:
namespace\f45(1067791399, 8);
namespace\__trap();
B9:
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
}
}
