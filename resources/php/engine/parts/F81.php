<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F81 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l12 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
F279::run(($l12 + 40) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l7, $l8, $l9);
$l9 = 0;
$l13 = (namespace\__loadI64($l12 + 48));
if ((($l13 !== 0))) { goto B17; }
if ((((namespace\__loadI64($l12 + 56)) === 0))) { goto B15; }
$l14 = (namespace\__loadI32($l12 + 40));
goto B16;
B17:
$l3 = (namespace\__loadI64($l11 + 8));
$l15 = (F2346::run($l3, $l13));
namespace\__storeI32($l12 + 36, $l15);
$l16 = (((($l3 ^ \PHP_INT_MIN) < (512 ^ \PHP_INT_MIN))) ? $l3 : 512) << (3 & 63);
$l17 = (((64 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l16 : 64;
$l14 = (namespace\__loadI32($l12 + 40));
$l7 = $l10 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l13))) { goto B42; }
if (($l15)) { goto B45; }
if (((((int)(((namespace\__loadI64($l12 + 56)) === 0))) === 0))) { goto B16; }
goto B15;
B45:
$l18 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l19 = (namespace\__loadI3216U((($l14 + (((($l9 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = ((((namespace\__loadI32($l11)) + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF;
$l9 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B41; }
if ((($l15 === 0))) { goto B41; }
if (($l7)) { goto B70; }
F1909::run($l12, $l0, $l1, $l2, $l4, $l5, $l6, $l19, $l16, 0, 0, $l17, ($l12 + 36) & 0xFFFFFFFF, $l11);
$l3 = (namespace\__loadI64($l12 + 8));
$l20 = (namespace\__loadI64($l12));
goto B69;
B70:
if ((((namespace\__loadI328U($l8)) !== $l7))) { goto B68; }
F1909::run(($l12 + 16) & 0xFFFFFFFF, $l0, $l1, $l2, $l4, $l5, $l6, $l19, $l9, $l10, 0, $l17, ($l12 + 36) & 0xFFFFFFFF, $l11);
$l3 = (namespace\__loadI64($l12 + 24));
$l20 = (namespace\__loadI64($l12 + 16));
$l16 = $l9;
B69:
$l9 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l16 = (($l20 === 1)) ? (((($l9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l9) : $l9;
$l3 = (namespace\__loadI64($l11 + 8));
$l15 = (namespace\__loadI32($l12 + 36));
continue 2;
B68:
$l8 = ($l8 + 28) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
break;
}
B42:
if (((((int)(((namespace\__loadI64($l12 + 56)) === 0))) === 0))) { goto B16; }
goto B15;
B41:
$l9 = $l18;
continue 1;
}
B16:
namespace\f85($l14);
B15:
$__bloodpdfEngineG0 = ($l12 + 64) & 0xFFFFFFFF;
}
}
