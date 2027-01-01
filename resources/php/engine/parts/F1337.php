<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1337 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l7 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((($l1 < 14))) { goto B9; }
$t1 = namespace\__loadI64($l0 + 32);
$l8 = ($l1 + 4294967282) & 0xFFFFFFFF;
if ((!(($l8 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B9; }
if (((((F1316::run($l2)) & 1) === 0))) { goto B9; }
$l1 = ((namespace\__loadI32($l0 + 24)) + ((($l8 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = (F1303::run($l1, $l6));
if ((($l4 != (0.0)))) { goto B23; }
if (((($l5 & 255) === 1))) { goto B23; }
if (($l0 & 1)) { goto B23; }
if (((namespace\__loadI328U((($l1 + 785) & 0xFFFFFFFF))))) { goto B23; }
F1338::run(($l7 + 78) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l7 + 78)) !== 1))) { goto B23; }
if (((namespace\__loadI328U($l7 + 79)) & 1)) { goto B23; }
$l9 = (namespace\__loadI64($l2 + 16));
$t17 = namespace\__loadI64($l2 + 8);
F1339::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, 0, (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t17);
if ((((namespace\__loadI64($l7 + 8)) !== 1))) { goto B23; }
$l9 = (namespace\__loadI64($l7 + 16));
$t21 = namespace\__loadI64($l1 + 1504);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN)))) { goto B7; }
$t23 = namespace\__loadI64($l1 + 1528);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { goto B6; }
$t25 = namespace\__loadI32($l1 + 1496);
$l0 = ((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t26 = namespace\__loadF32((($t25 + $l0) & 0xFFFFFFFF));
$t28 = namespace\__loadF32((((namespace\__loadI32($l1 + 1520)) + $l0) & 0xFFFFFFFF));
$t29 = namespace\__loadI3216U($l1 + 768);
$l4 = (F1340::run($t26, $t28, $l3, $t29));
goto B8;
B23:
F1317::run(($l7 + 48) & 0xFFFFFFFF, $l1, $l2, ((int)(($l4 == (0.0)))) & ((int)((($l5 & 255) !== 1))), $l0);
$l0 = (namespace\__loadI32($l7 + 48));
$l9 = (namespace\__loadI64($l7 + 56));
F1341::run(($l7 + 24) & 0xFFFFFFFF, $l1, (($l9 === 0)) ? 1299072 : $l0, $l9);
if ((((namespace\__loadI64($l7 + 64)) === 0))) { goto B71; }
namespace\f85($l0);
B71:
$t35 = namespace\__loadI3216U($l7 + 40);
$t36 = namespace\__loadF64($l7 + 24);
$t37 = namespace\__loadF64($l7 + 32);
$t38 = namespace\__loadI3216U((($l1 + 768) & 0xFFFFFFFF));
$t39 = F1340::run($t36, $t37, $l3, $t38);
$l4 = ($l4 * ((float)$t35)) + $t39;
goto B8;
B9:
$l4 = (F1183::run($l0, $l1, $l2, $l3, $l4, $l5, $l6));
B8:
$__bloodpdfEngineG0 = ($l7 + 80) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
B7:
namespace\f48(41682920, 69);
namespace\__trap();
B6:
namespace\f48(41682920, 80);
namespace\__trap();
}
}
