<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3231 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F556::run(($l0 + 48) & 0xFFFFFFFF);
F3230::run(($l0 + 72) & 0xFFFFFFFF);
F556::run(($l0 + 96) & 0xFFFFFFFF);
F556::run(($l0 + 120) & 0xFFFFFFFF);
F556::run(($l0 + 144) & 0xFFFFFFFF);
F556::run(($l0 + 168) & 0xFFFFFFFF);
F556::run(($l0 + 192) & 0xFFFFFFFF);
F556::run(($l0 + 216) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 256)) === 0))) { goto B14; }
$l2 = (namespace\__loadI64($l0 + 248));
if ((($l2 !== 0))) { goto B18; }
$l0 = ($l0 + 240) & 0xFFFFFFFF;
namespace\__zero24($l0);
goto B14;
B18:
$t4 = namespace\__loadI32($l0 + 240);
namespace\f2422(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 48, 8, 1);
$l2 = (namespace\__loadI64($l1 + 8));
$l3 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l0 + 256, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l0 + 248, $l3);
namespace\__storeI32($l0 + 244, 0);
namespace\__storeI6432($l0 + 240, $l2);
B14:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
