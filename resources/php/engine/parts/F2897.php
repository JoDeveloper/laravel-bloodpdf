<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2897 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F3057::run(($l0 + 568) & 0xFFFFFFFF);
F2837::run(($l0 + 488) & 0xFFFFFFFF);
namespace\f73(($l0 + 616) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 656)) === 0))) { goto B10; }
$l2 = (namespace\__loadI64($l0 + 648));
if ((($l2 !== 0))) { goto B14; }
$l3 = ($l0 + 640) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B10;
B14:
$t4 = namespace\__loadI32($l0 + 640);
namespace\f2349(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 8, 4, 1);
$l2 = (namespace\__loadI64($l1 + 8));
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l0 + 656, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l0 + 648, $l4);
namespace\__storeI32($l0 + 644, 0);
namespace\__storeI6432($l0 + 640, $l2);
B10:
F500::run(($l0 + 664) & 0xFFFFFFFF);
F2959::run(($l0 + 280) & 0xFFFFFFFF);
F284::run(($l0 + 688) & 0xFFFFFFFF);
F3014::run(($l0 + 712) & 0xFFFFFFFF);
F500::run(($l0 + 736) & 0xFFFFFFFF);
F1510::run(($l0 + 760) & 0xFFFFFFFF);
F3058::run(($l0 + 784) & 0xFFFFFFFF);
F500::run(($l0 + 808) & 0xFFFFFFFF);
F3059::run($l0);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
