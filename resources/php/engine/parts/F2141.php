<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2141 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
namespace\__zero24($l3 + 96);
namespace\__storeI64($l3 + 88, 0);
F1897::run(($l3 + 88) & 0xFFFFFFFF, $l0, $l1, $l2);
if (((namespace\__loadI328U($l3 + 88)))) { goto B12; }
$l2 = 0;
$l1 = 1098060;
$l5 = 0;
goto B11;
B12:
$l5 = (namespace\__loadI64($l3 + 112));
$l4 = (namespace\__loadI64($l3 + 104));
$l2 = (namespace\__loadI32($l3 + 100));
$l1 = (namespace\__loadI32($l3 + 96));
B11:
namespace\__storeI64($l3 + 128, $l4);
namespace\__storeI32($l3 + 124, $l2);
namespace\__storeI32($l3 + 120, $l1);
namespace\__storeI64($l3 + 136, $l5);
F1987::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF);
if ((($l5 < 1))) { goto B35; }
namespace\f64(($l3 + 120) & 0xFFFFFFFF);
B35:
namespace\__copy($__bloodpdfEngineM, ($l3 + 168) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, 40);
namespace\__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF, 40);
F1988::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l3 + 8)) === 0))) { goto B44; }
namespace\__storeI64($l3 + 160, (namespace\__loadI64($l3 + 200)));
namespace\__storeI64($l3 + 152, (namespace\__loadI64($l3 + 192)));
namespace\__storeI64($l3 + 144, (namespace\__loadI64($l3 + 184)));
namespace\__storeI64($l3 + 184, 0);
namespace\__storeI64($l3 + 192, 0);
namespace\__storeI64($l3 + 200, 0);
$l2 = (namespace\f322(($l3 + 144) & 0xFFFFFFFF, 1229680));
if ((((namespace\__loadI64($l3 + 160)) < 1))) { goto B43; }
namespace\f64(($l3 + 144) & 0xFFFFFFFF);
goto B43;
B44:
$l2 = 0;
if ((((namespace\__loadI328U($l3 + 168)) !== 1))) { goto B43; }
F1990::run(($l3 + 168) & 0xFFFFFFFF);
B43:
$__bloodpdfEngineG0 = ($l3 + 208) & 0xFFFFFFFF;
return $l2;
}
}
