<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1803 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l7 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
namespace\__storeI64($l7 + 39, 0);
namespace\__storeI64($l7 + 32, 0);
$l9 = $l6 & 1;
$l10 = ($l9) ? 3 : 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l4))) { goto B19; }
if ((($l8 === $l3))) { goto B18; }
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l12 = ($l2 + (((($l8 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l12 + 8));
$l6 = 20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l13 === 0))) === 0))) { goto B33; }
$l8 = $l11;
continue 2;
B33:
$l14 = ((namespace\__loadI32($l12)) + $l6) & 0xFFFFFFFF;
$l15 = (namespace\__loadI6416U((($l14 + 2) & 0xFFFFFFFF)));
$l16 = (namespace\__loadI32((($l14 + 4294967280) & 0xFFFFFFFF)));
if ((($l9 === 0))) { goto B46; }
$t8 = namespace\__loadI6416U($l14);
$l16 = (int)((((\is_int($v64 = $t8 + $l16) ? $v64 : namespace\__add64($t8, $l16))) === $l5));
goto B45;
B46:
$l16 = (int)(($l5 === $l16));
B45:
if ((!namespace\__ltu64($l4, ((\is_int($v64 = $l8 + $l15) ? $v64 : namespace\__add64($l8, $l15)))))) { goto B55; }
if ((($l16 === 0))) { goto B55; }
$t11 = namespace\__loadI32((($l14 + 4294967276) & 0xFFFFFFFF));
F1801::run(($l7 + 16) & 0xFFFFFFFF, $l1, $t11, $l10);
F567::run($l7, ($l7 + 32) & 0xFFFFFFFF, ($l7 + 16) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 40, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l7 + 32, (namespace\__loadI64($l7)));
B55:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l6 = ($l6 + 28) & 0xFFFFFFFF;
continue 1;
}
break;
}
B19:
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l7 + 40)));
namespace\__storeI64($l0, (namespace\__loadI64($l7 + 32)));
$__bloodpdfEngineG0 = ($l7 + 48) & 0xFFFFFFFF;
return;
B18:
namespace\f48(925593136, 12);
namespace\__trap();
}
}
