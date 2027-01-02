<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2144 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 6304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = namespace\__loadI32($l0 + 728);
$t1 = namespace\__loadI64($l0 + 736);
F554::run(($l4 + 3152) & 0xFFFFFFFF, $t0, $t1, $l2);
if ((((namespace\__loadI328U($l4 + 3488)) !== 1))) { goto B7; }
F1149::run(($l4 + 3488) & 0xFFFFFFFF);
B7:
namespace\__storeI64($l4 + 4648, 0);
namespace\__storeI328($l4 + 3488, 0);
namespace\__storeI64($l4 + 4656, 0);
namespace\__storeI328($l4 + 4664, 0);
if (((($l3 & 1) === 0))) { goto B17; }
if (((((F536::run(($l0 + 2496) & 0xFFFFFFFF, $l1, 1241832)) & 1) === 0))) { goto B20; }
namespace\__storeI328($l4 + 4664, 2);
namespace\__storeI64($l4 + 4656, 4636737291354636288);
B20:
if ((((namespace\__loadI328U($l4 + 4736)) === 0))) { goto B27; }
namespace\__storeI64($l4 + 4728, 0);
namespace\__storeI64($l4 + 4720, 0);
namespace\__storeI328($l4 + 4736, 1);
B27:
namespace\__storeI64($l4 + 4752, 0);
namespace\__storeI64($l4 + 4744, 0);
namespace\__storeI328($l4 + 4760, 4);
B17:
namespace\__copy($__bloodpdfEngineM, $l4, ($l4 + 3152) & 0xFFFFFFFF, 3152);
$l0 = (F134::run(($l0 + 472) & 0xFFFFFFFF, $l4));
$__bloodpdfEngineG0 = ($l4 + 6304) & 0xFFFFFFFF;
return $l0;
}
}
