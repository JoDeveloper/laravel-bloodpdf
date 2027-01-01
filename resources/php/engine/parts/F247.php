<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F247 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 1216) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
namespace\__fill($__bloodpdfEngineM, ($l2 + 648) & 0xFFFFFFFF, 0, 568);
F248::run($l2, $l0, $l1, 0, 1244976);
$l4 = (namespace\__loadI64($l0 + 32));
$l5 = (namespace\__loadF64($l2));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B22; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l6 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 24)) + $l3) & 0xFFFFFFFF))) | $l6;
$l3 = ($l3 + 920) & 0xFFFFFFFF;
continue 1;
}
B22:
$l7 = 0.0;
if (((($l6 & 1) === 0))) { goto B36; }
F249::run(($l2 + 648) & 0xFFFFFFFF, $l0, $l1, 0, 1244976, 0, 0);
$t6 = namespace\__loadI32($l2 + 968);
$t7 = namespace\__loadI64($l2 + 976);
$t8 = namespace\__loadI64($l2 + 984);
F250::run($t6, $t7, $t8);
$t9 = namespace\__loadI32($l2 + 992);
$t10 = namespace\__loadI64($l2 + 1000);
$t11 = namespace\__loadI64($l2 + 1008);
F251::run($t9, $t10, $t11);
$l3 = (namespace\__loadI328U($l2 + 648));
namespace\__copy($__bloodpdfEngineM, ($l2 + 17) & 0xFFFFFFFF, (($l2 + 648) & 0xFFFFFFFF) | 1, 319);
if ((($l3 === 0))) { goto B36; }
namespace\__copy($__bloodpdfEngineM, ($l2 + 336) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, 312);
$l8 = 0.0;
$l9 = 0.0;
if ((((namespace\__loadI328U($l2 + 636)) < 2))) { goto B56; }
$l9 = 0.0;
$l7 = (namespace\__loadF64($l2 + 624));
if (((((int)(($l7 >= (0.0)))) === 0))) { goto B56; }
$l9 = $l7;
if ((($l7 != (0.0)))) { goto B56; }
$l9 = 0.0;
B56:
if ((((namespace\__loadI328U($l2 + 604)) < 2))) { goto B70; }
$l8 = 0.0;
$l7 = (namespace\__loadF64($l2 + 592));
if (((((int)(($l7 >= (0.0)))) === 0))) { goto B70; }
$l8 = $l7;
if ((($l7 != (0.0)))) { goto B70; }
$l8 = 0.0;
B70:
$l7 = 0.0;
$l10 = 0.0;
$l11 = (namespace\f252(($l2 + 408) & 0xFFFFFFFF, $l5));
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B86; }
$l10 = $l11;
if ((($l11 != (0.0)))) { goto B86; }
$l10 = 0.0;
B86:
$l11 = (namespace\f252(($l2 + 360) & 0xFFFFFFFF, $l5));
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B96; }
$l7 = $l11;
if ((($l11 != (0.0)))) { goto B96; }
$l7 = 0.0;
B96:
$l12 = $l10 + $l7;
$l10 = 0.0;
$l11 = 0.0;
$l7 = (namespace\f252(($l2 + 504) & 0xFFFFFFFF, $l5));
if (((((int)(($l7 >= (0.0)))) === 0))) { goto B109; }
$l11 = $l7;
if ((($l7 != (0.0)))) { goto B109; }
$l11 = 0.0;
B109:
$l7 = (namespace\f252(($l2 + 456) & 0xFFFFFFFF, $l5));
$t34 = namespace\__loadI32($l2 + 552);
$t35 = namespace\__loadI64($l2 + 560);
$t36 = namespace\__loadI64($l2 + 568);
F253::run($t34, $t35, $t36);
$l5 = $l12 + $l11;
if (((((int)(($l7 >= (0.0)))) === 0))) { goto B126; }
$l10 = $l7;
if ((($l7 != (0.0)))) { goto B126; }
$l10 = 0.0;
B126:
$l7 = $l8 + ($l9 + ($l5 + $l10));
B36:
$__bloodpdfEngineG0 = ($l2 + 1216) & 0xFFFFFFFF;
return $l7;
}
}
