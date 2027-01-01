<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2903 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F3148::run(($l0 + 80) & 0xFFFFFFFF);
F1508::run(($l0 + 104) & 0xFFFFFFFF);
F1508::run(($l0 + 128) & 0xFFFFFFFF);
F1508::run(($l0 + 152) & 0xFFFFFFFF);
F2490::run(($l0 + 176) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 216)) === 0))) { goto B12; }
$l2 = (namespace\__loadI64($l0 + 208));
if ((($l2 !== 0))) { goto B16; }
$l3 = ($l0 + 200) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B12;
B16:
$t4 = namespace\__loadI32($l0 + 200);
namespace\f2348(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 4, 1, 1);
$l2 = (namespace\__loadI64($l1 + 8));
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l0 + 216, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l0 + 208, $l4);
namespace\__storeI32($l0 + 204, 0);
namespace\__storeI6432($l0 + 200, $l2);
B12:
F563::run(($l0 + 224) & 0xFFFFFFFF);
F2850::run(($l0 + 248) & 0xFFFFFFFF);
F3252::run(($l0 + 272) & 0xFFFFFFFF);
F3252::run(($l0 + 296) & 0xFFFFFFFF);
F3253::run($l0);
F772::run(($l0 + 320) & 0xFFFFFFFF);
F3092::run(($l0 + 344) & 0xFFFFFFFF);
F3092::run(($l0 + 368) & 0xFFFFFFFF);
namespace\f73(($l0 + 392) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
