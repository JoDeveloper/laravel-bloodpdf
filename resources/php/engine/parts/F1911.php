<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1911 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l2 >= 64))) { goto B16; }
$l4 = 0;
$l5 = (namespace\__loadI64($l0 + 2432));
$l6 = $l1;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B20; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B20:
$l7 = (namespace\__loadI64($l0 + 736));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B32; }
$l8 = (namespace\__loadI32($l0 + 728));
$l4 = ($l8 + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l4 + 3059));
if ((($l9 === 20))) { goto B16; }
namespace\f562($l3, ($l4 + 1496) & 0xFFFFFFFF, -1.0);
if ((((namespace\__loadI64($l3)) !== 0))) { goto B16; }
if ((((namespace\__loadI328U($l4 + 3132)) !== 2))) { goto B48; }
$l2 = 1;
goto B15;
B48:
$l10 = 524528 >> ($l9 & 31);
$l4 = 4294967295;
$l11 = (namespace\__loadI64($l0 + 2648));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B57; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B57:
$l12 = ($l2 + 1) & 0xFFFFFFFF;
$l9 = ($l7 & 0xFFFFFFFF);
$l10 = $l10 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 4294967295))) { goto B16; }
$l6 = $l4;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B31; }
$l1 = ((namespace\__loadI32($l0 + 2640)) + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1 + 26)) !== 1))) { goto B76; }
$l2 = 0;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B83; }
$l2 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B83:
if ((($l2 >= $l9))) { goto B30; }
if (($l10)) { goto B92; }
$l2 = ($l8 + ((($l2 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l2 + 3059)) === 19))) { goto B92; }
$l13 = (namespace\__loadI328U((($l2 + 1512) & 0xFFFFFFFF)));
if ((($l13 === 2))) { goto B92; }
if ((($l13 !== 3))) { goto B76; }
if ((((namespace\__loadF64((($l2 + 1504) & 0xFFFFFFFF))) == (0.0)))) { goto B76; }
B92:
$l2 = 1;
if (((F1911::run($l0, $l4, $l12)) & 1)) { goto B15; }
B76:
$l4 = (namespace\__loadI32($l1 + 8));
continue 1;
}
B32:
namespace\f48(1396377561, 9);
namespace\__trap();
B31:
namespace\f48(1396377561, 81);
namespace\__trap();
B30:
namespace\f48(1396377561, 90);
namespace\__trap();
B16:
$l2 = 0;
B15:
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l2;
}
}
