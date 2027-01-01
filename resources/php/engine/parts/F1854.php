<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1854 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if ((((namespace\__loadF64($l1 + 16)) <= (0.0)))) { goto B4; }
if ((((namespace\__loadF64($l1 + 24)) <= (0.0)))) { goto B4; }
if (((((namespace\__loadI328U($l5 + 3)) & 255) === 0))) { goto B4; }
if ((((namespace\__loadF64($l3 + 16)) <= (0.0)))) { goto B14; }
if ((((namespace\__loadF64($l3 + 24)) <= (0.0)))) { goto B14; }
namespace\f78(($l6 + 8) & 0xFFFFFFFF, 0, 0, 0, 56, 24, 0, 1863948707);
namespace\__storeI64($l6 + 656, 0);
namespace\__storeI32($l6 + 652, 0);
namespace\__storeI64($l6 + 664, (namespace\__loadI64($l6 + 24)));
namespace\__storeI6432($l6 + 648, (namespace\__loadI64($l6 + 8)));
F1848::run(($l6 + 648) & 0xFFFFFFFF, $l1, $l2);
F1848::run(($l6 + 648) & 0xFFFFFFFF, $l3, $l4);
namespace\__storeI328($l6 + 432, 0);
namespace\__storeI328($l6 + 32, 0);
namespace\__storeI328($l6 + 352, 0);
namespace\__storeI328($l6 + 512, 0);
namespace\__storeI328($l6 + 192, 0);
namespace\__fill($__bloodpdfEngineM, ($l6 + 552) & 0xFFFFFFFF, 0, 48);
namespace\__storeI32($l6 + 639, 0);
namespace\__storeI64($l6 + 632, 0);
namespace\__storeI3216($l6 + 643, 0);
namespace\__storeI64($l6 + 600, 4607182418800017408);
namespace\__storeI328($l6 + 645, 0);
namespace\__storeI64($l6 + 624, 4607182418800017408);
namespace\__storeI64($l6 + 616, 4607182418800017408);
namespace\__storeI64($l6 + 608, 0);
namespace\__storeI64($l6 + 552, (namespace\__loadI64($l6 + 648)));
namespace\__storeI64($l6 + 560, (namespace\__loadI64($l6 + 656)));
namespace\__storeI64($l6 + 568, (namespace\__loadI64($l6 + 664)));
namespace\__storeI328($l6 + 642, 1);
namespace\__storeI32($l6 + 633, (namespace\__loadI32($l5)));
namespace\__storeI328($l6 + 632, 1);
F1414::run($l0, ($l6 + 32) & 0xFFFFFFFF);
goto B4;
B14:
$t16 = namespace\__loadI32($l5);
F1553::run($l0, $l1, $l2, $t16);
B4:
$__bloodpdfEngineG0 = ($l6 + 672) & 0xFFFFFFFF;
}
}
