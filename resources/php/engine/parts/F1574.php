<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1574 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
namespace\__storeI32($l1 + 656, (F70::run($l9)));
namespace\__storeI3216($l2 + 272, 0);
namespace\__storeI32($l2 + 264, $l3);
namespace\__storeI64($l2 + 8, 0);
namespace\__storeI64($l2, 4607182418800017408);
namespace\__storeI64($l2 + 16, 0);
namespace\__storeI64($l2 + 32, 0);
namespace\__storeI64($l2 + 24, 4607182418800017408);
namespace\__storeI64($l2 + 40, 0);
$l9 = (namespace\__loadI328U($l1 + 272));
$l3 = (namespace\__loadI328U($l2 + 864));
if ((((namespace\__loadI64($l2 + 248)) === 0))) { goto B21; }
namespace\__storeI64($l2 + 248, 0);
B21:
$l11 = $l9 | $l3;
$l12 = ($l1 + 568) & 0xFFFFFFFF;
F721::run($l12);
namespace\__fill($__bloodpdfEngineM, $l12, 0, 59);
if ((((namespace\__loadI64($l1 + 640)) === 0))) { goto B31; }
namespace\__storeI64($l1 + 640, 0);
B31:
$l9 = ($l1 + 632) & 0xFFFFFFFF;
$l3 = $l11 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B39; }
$l13 = (namespace\__loadF64((($l7 + 16) & 0xFFFFFFFF)));
$l14 = (namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI6432U($l7));
if ((($l3 === 0))) { goto B50; }
namespace\f98($l9, 1094917, 14);
B50:
namespace\f98($l9, 1094001, 2);
if ((($l14 != (0.0)))) { goto B57; }
if ((($l13 == (0.0)))) { goto B56; }
B57:
namespace\f98($l9, 1093623, 8);
F1444::run($l9, $l14, -$l13, 1221160);
B56:
F1422::run($l9, 1221376, $l15);
namespace\f98($l9, 1094834, 6);
if ((($l3 === 0))) { goto B68; }
namespace\f98($l9, 1094912, 4);
B68:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
B39:
$l8 = (namespace\__loadI64($l6 + 8));
if ((($l8 === 0))) { goto B78; }
if (((($l11 & 1) === 0))) { goto B84; }
namespace\f98($l9, 1094917, 14);
$t18 = namespace\__loadI32($l6);
$t19 = namespace\__loadI32($l1 + 656);
F1117::run(($l2 + 280) & 0xFFFFFFFF, $l2, $l9, $l12, $t18, $l8, 0, $l8, $l4, $l5, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, $l10, 0, $t19);
F1118::run(0, 0, 0);
F1119::run($l12, $l9);
namespace\f98($l9, 1094912, 4);
goto B83;
B84:
$t20 = namespace\__loadI32($l6);
$t21 = namespace\__loadI32($l1 + 656);
F1117::run(($l2 + 280) & 0xFFFFFFFF, $l2, $l9, $l12, $t20, $l8, 0, $l8, $l4, $l5, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, $l10, 0, $t21);
F1118::run(0, 0, 0);
F1119::run($l12, $l9);
B83:
F452::run($l6, 0);
B78:
F1125::run($l2);
$t22 = namespace\__loadI32($l1 + 632);
$l8 = (namespace\__loadI64($l1 + 640));
$l9 = (($l8 === 0)) ? 1298688 : $t22;
if (((($l10 & 1) === 0))) { goto B109; }
F1575::run($l0, $l9, $l8, ($l2 + 280) & 0xFFFFFFFF);
return;
B109:
F1576::run($l0, $l9, $l8);
}
}
