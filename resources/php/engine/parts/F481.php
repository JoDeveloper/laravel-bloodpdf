<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F481 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F2416::run($l0);
namespace\f115(($l0 + 568) & 0xFFFFFFFF);
F3061::run(($l0 + 592) & 0xFFFFFFFF);
F2361::run(($l0 + 616) & 0xFFFFFFFF);
F2361::run(($l0 + 640) & 0xFFFFFFFF);
F2361::run(($l0 + 664) & 0xFFFFFFFF);
F3177::run(($l0 + 688) & 0xFFFFFFFF);
F3177::run(($l0 + 712) & 0xFFFFFFFF);
F3061::run(($l0 + 736) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 776)) === 0))) { goto B16; }
$l2 = (namespace\__loadI64($l0 + 768));
if ((($l2 !== 0))) { goto B20; }
$l3 = ($l0 + 760) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B16;
B20:
$t4 = namespace\__loadI32($l0 + 760);
namespace\f2422(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 1, 1, 1);
$l2 = (namespace\__loadI64($l1 + 8));
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l0 + 776, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l0 + 768, $l4);
namespace\__storeI32($l0 + 764, 0);
namespace\__storeI6432($l0 + 760, $l2);
B16:
F3237::run(($l0 + 784) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
