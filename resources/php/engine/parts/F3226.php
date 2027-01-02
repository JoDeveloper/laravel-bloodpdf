<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3226 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F357::run(($l0 + 1000) & 0xFFFFFFFF);
F1034::run(($l0 + 2528) & 0xFFFFFFFF);
F556::run(($l0 + 2552) & 0xFFFFFFFF);
F557::run(($l0 + 1280) & 0xFFFFFFFF);
F557::run(($l0 + 1408) & 0xFFFFFFFF);
F3197::run(($l0 + 2576) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 2616)) === 0))) { goto B13; }
$l2 = (namespace\__loadI64($l0 + 2608));
if ((($l2 !== 0))) { goto B17; }
$l3 = ($l0 + 2600) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B13;
B17:
$t4 = namespace\__loadI32($l0 + 2600);
namespace\f2422(($l1 + 24) & 0xFFFFFFFF, $t4, $l2, $l2, 80, 8, 1);
$l2 = (namespace\__loadI64($l1 + 24));
$l4 = (namespace\__loadI64($l1 + 32));
namespace\__storeI64($l0 + 2616, (namespace\__loadI64($l1 + 40)));
namespace\__storeI64($l0 + 2608, $l4);
namespace\__storeI32($l0 + 2604, 0);
namespace\__storeI6432($l0 + 2600, $l2);
B13:
if ((((namespace\__loadI64($l0 + 2640)) === 0))) { goto B40; }
$l2 = (namespace\__loadI64($l0 + 2632));
if ((($l2 !== 0))) { goto B44; }
$l3 = ($l0 + 2624) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B40;
B44:
$t12 = namespace\__loadI32($l0 + 2624);
namespace\f2422($l1, $t12, $l2, $l2, 24, 8, 1);
$l2 = (namespace\__loadI64($l1));
$l4 = (namespace\__loadI64($l1 + 8));
namespace\__storeI64($l0 + 2640, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 2632, $l4);
namespace\__storeI32($l0 + 2628, 0);
namespace\__storeI6432($l0 + 2624, $l2);
B40:
F3381::run($l0);
F3061::run(($l0 + 2648) & 0xFFFFFFFF);
F3061::run(($l0 + 2672) & 0xFFFFFFFF);
F3069::run(($l0 + 2696) & 0xFFFFFFFF);
F3137::run(($l0 + 2720) & 0xFFFFFFFF);
namespace\f115(($l0 + 2744) & 0xFFFFFFFF);
F769::run(($l0 + 1536) & 0xFFFFFFFF);
F557::run(($l0 + 1664) & 0xFFFFFFFF);
F557::run(($l0 + 1792) & 0xFFFFFFFF);
F557::run(($l0 + 1920) & 0xFFFFFFFF);
F557::run(($l0 + 2048) & 0xFFFFFFFF);
F557::run(($l0 + 2176) & 0xFFFFFFFF);
F2340::run(($l0 + 2768) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
}
}
