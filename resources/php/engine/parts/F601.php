<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F601 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__storeI32($l0 + 3208, $l1);
$t0 = namespace\__loadI64($l0 + 2648);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B6; }
$l1 = ((namespace\__loadI32($l0 + 2640)) + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 8, (namespace\__loadI64((($l1 + 568) & 0xFFFFFFFF))));
namespace\__storeI64($l3 + 16, (namespace\__loadI64((($l1 + 576) & 0xFFFFFFFF))));
$l4 = (namespace\__loadI64((($l1 + 584) & 0xFFFFFFFF)));
namespace\__storeI64($l3 + 24, $l4);
if ((($l4 > 0))) { goto B20; }
if ((($l4 !== -5764607523034234880))) { goto B19; }
B20:
namespace\f73(($l3 + 8) & 0xFFFFFFFF);
B19:
$l1 = ($l0 + 2688) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2704)) < 1))) { goto B29; }
namespace\f64($l1);
B29:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l1, (namespace\__loadI64($l3 + 8)));
namespace\__storeF64($l0 + 3144, $l2);
namespace\__storeI3216($l0 + 3253, 1);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
B6:
namespace\f48(1858755412, 8);
namespace\__trap();
}
}
