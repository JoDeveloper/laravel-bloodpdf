<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2305 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI32(0 + 1299592));
$l5 = (namespace\__loadI64(0 + 1298000));
F57::run(($l3 + 16) & 0xFFFFFFFF, (int)(($l4 === 0)), $l5);
$l6 = (namespace\__loadI64(0 + 1299360));
namespace\__storeI64($l3 + 8, $l6);
if ((($l6 === 0))) { goto B13; }
namespace\__storeI64(0 + 1299360, 0);
B13:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B19; }
$l6 = $l2;
if ((!namespace\__ltu64(((\is_int($v64 = $l1 + $l6) ? $v64 : namespace\__add64($l1, $l6))), 4294967296))) { goto B19; }
if (($l1)) { goto B25; }
if (($l2)) { goto B18; }
B25:
$l1 = (F2306::run($l0, $l1, $l6));
if ((((namespace\__loadI32(0 + 1299592)) === 0))) { goto B33; }
if (((namespace\__loadI32(0 + 1297992)))) { goto B38; }
namespace\__storeI64(0 + 1298000, $l5);
goto B37;
B38:
F55::run($l5);
B37:
if (($l4)) { goto B33; }
F56::run();
B33:
F58::run(($l3 + 16) & 0xFFFFFFFF);
$t14 = namespace\__loadI64(0 + 1299360);
$l6 = (namespace\__loadI64($l3 + 8));
if ((($t14 === $l6))) { goto B52; }
namespace\__storeI64(0 + 1299360, $l6);
B52:
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
B19:
F51::run(700306636, 4294967295);
namespace\__trap();
B18:
F51::run(700306636, 4294967295);
namespace\__trap();
}
}
