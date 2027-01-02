<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F659 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F787::run(($l0 + 192) & 0xFFFFFFFF);
F556::run(($l0 + 216) & 0xFFFFFFFF);
F2443::run(($l0 + 240) & 0xFFFFFFFF);
namespace\f115(($l0 + 264) & 0xFFFFFFFF);
namespace\f115(($l0 + 288) & 0xFFFFFFFF);
namespace\f115(($l0 + 360) & 0xFFFFFFFF);
namespace\f115(($l0 + 384) & 0xFFFFFFFF);
namespace\f115(($l0 + 408) & 0xFFFFFFFF);
namespace\f115(($l0 + 432) & 0xFFFFFFFF);
F1586::run(($l0 + 456) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 496)) === 0))) { goto B17; }
$l2 = (namespace\__loadI64($l0 + 488));
if ((($l2 !== 0))) { goto B21; }
$l3 = ($l0 + 480) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B17;
B21:
$t4 = namespace\__loadI32($l0 + 480);
namespace\f2422(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 24, 8, 1);
$l2 = (namespace\__loadI64($l1 + 8));
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l0 + 496, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l0 + 488, $l4);
namespace\__storeI32($l0 + 484, 0);
namespace\__storeI6432($l0 + 480, $l2);
B17:
F3340::run($l0);
F792::run(($l0 + 504) & 0xFFFFFFFF);
F556::run(($l0 + 528) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
