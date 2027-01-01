<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3071 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F402::run(($l0 + 976) & 0xFFFFFFFF);
F994::run(($l0 + 2504) & 0xFFFFFFFF);
F563::run(($l0 + 2528) & 0xFFFFFFFF);
F564::run(($l0 + 1256) & 0xFFFFFFFF);
F564::run(($l0 + 1384) & 0xFFFFFFFF);
F3093::run(($l0 + 2552) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 2592)) === 0))) { goto B13; }
$l2 = (namespace\__loadI64($l0 + 2584));
if ((($l2 !== 0))) { goto B17; }
$l3 = ($l0 + 2576) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B13;
B17:
$t4 = namespace\__loadI32($l0 + 2576);
namespace\f2348(($l1 + 24) & 0xFFFFFFFF, $t4, $l2, $l2, 80, 8, 1);
$l2 = (namespace\__loadI64($l1 + 24));
$l4 = (namespace\__loadI64($l1 + 32));
namespace\__storeI64($l0 + 2592, (namespace\__loadI64($l1 + 40)));
namespace\__storeI64($l0 + 2584, $l4);
namespace\__storeI32($l0 + 2580, 0);
namespace\__storeI6432($l0 + 2576, $l2);
B13:
if ((((namespace\__loadI64($l0 + 2616)) === 0))) { goto B40; }
$l2 = (namespace\__loadI64($l0 + 2608));
if ((($l2 !== 0))) { goto B44; }
$l3 = ($l0 + 2600) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B40;
B44:
$t12 = namespace\__loadI32($l0 + 2600);
namespace\f2348($l1, $t12, $l2, $l2, 24, 8, 1);
$l2 = (namespace\__loadI64($l1));
$l4 = (namespace\__loadI64($l1 + 8));
namespace\__storeI64($l0 + 2616, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 2608, $l4);
namespace\__storeI32($l0 + 2604, 0);
namespace\__storeI6432($l0 + 2600, $l2);
B40:
F3267::run($l0);
F2912::run(($l0 + 2624) & 0xFFFFFFFF);
F2912::run(($l0 + 2648) & 0xFFFFFFFF);
F3265::run(($l0 + 2672) & 0xFFFFFFFF);
F3233::run(($l0 + 2696) & 0xFFFFFFFF);
F746::run(($l0 + 1512) & 0xFFFFFFFF);
F564::run(($l0 + 1640) & 0xFFFFFFFF);
F564::run(($l0 + 1768) & 0xFFFFFFFF);
F564::run(($l0 + 1896) & 0xFFFFFFFF);
F564::run(($l0 + 2024) & 0xFFFFFFFF);
F564::run(($l0 + 2152) & 0xFFFFFFFF);
F2278::run(($l0 + 2720) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
}
}
