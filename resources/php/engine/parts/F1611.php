<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1611 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 6320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = namespace\__loadI32($l0 + 728);
$t1 = namespace\__loadI64($l0 + 736);
F554::run(($l3 + 3168) & 0xFFFFFFFF, $t0, $t1, $l1);
$l1 = (namespace\__loadI328U($l3 + 4680));
if ((($l1 === 2))) { goto B8; }
if ((($l1 !== 3))) { goto B7; }
if ((((namespace\__loadF64($l3 + 4672)) == (0.0)))) { goto B7; }
B8:
namespace\__storeI328($l3 + 4680, 0);
namespace\__storeI64($l3 + 4672, 0);
namespace\__storeI64($l3 + 4664, 0);
B7:
$l1 = (namespace\__loadI328U($l3 + 4752));
if ((($l1 === 2))) { goto B24; }
if ((($l1 !== 3))) { goto B23; }
if ((((namespace\__loadF64($l3 + 4744)) == (0.0)))) { goto B23; }
B24:
$l1 = ($l3 + 4736) & 0xFFFFFFFF;
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI64($l1, 0);
namespace\__storeI328($l3 + 4752, ($l2 ^ 4294967295) & 1);
B23:
$l1 = (namespace\__loadI328U($l3 + 4776));
if ((($l1 === 2))) { goto B41; }
if ((($l1 !== 3))) { goto B40; }
if ((((namespace\__loadF64($l3 + 4768)) == (0.0)))) { goto B40; }
B41:
$l1 = ($l3 + 4760) & 0xFFFFFFFF;
namespace\__storeI64($l1, 0);
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI64($l3 + 3160, 0);
namespace\__storeI64($l3 + 3152, 0);
namespace\__storeI328($l3 + 4776, ($l2 & 1) ? 0 : 4);
B40:
namespace\__copy($__bloodpdfEngineM, $l3, ($l3 + 3168) & 0xFFFFFFFF, 3152);
$l0 = (F134::run(($l0 + 472) & 0xFFFFFFFF, $l3));
$__bloodpdfEngineG0 = ($l3 + 6320) & 0xFFFFFFFF;
return $l0;
}
}
