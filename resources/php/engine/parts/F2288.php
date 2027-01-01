<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2288 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((((namespace\__loadI64($l0 + 1392)) === 0))) { goto B10; }
$l3 = ($l1 & 0xFFFFFFFF);
$l4 = ($l0 + 1304) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l2 + 192) & 0xFFFFFFFF, $l4, 128);
$l0 = 0;
namespace\__fill($__bloodpdfEngineM, $l4, 0, 128);
namespace\__fill($__bloodpdfEngineM, ($l2 + 64) & 0xFFFFFFFF, 0, 128);
$l5 = ($l2 + 40) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l0))) { goto B21; }
F2066::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 192) & 0xFFFFFFFF, $l0);
if ((((namespace\__loadI328U($l2 + 32)) === 0))) { goto B27; }
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l5)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l5 + 16)));
$l1 = (namespace\__loadI64($l2 + 56));
$l6 = (namespace\__loadI64($l2 + 48));
$l7 = (namespace\__loadI32($l2 + 40));
F1761::run(($l2 + 8) & 0xFFFFFFFF);
F304::run($l7, $l6, $l1);
F756::run(($l2 + 64) & 0xFFFFFFFF, $l0, ($l2 + 8) & 0xFFFFFFFF);
B27:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
B21:
F2299::run(($l2 + 192) & 0xFFFFFFFF);
F2299::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 64) & 0xFFFFFFFF, 128);
B10:
$__bloodpdfEngineG0 = ($l2 + 320) & 0xFFFFFFFF;
}
}
