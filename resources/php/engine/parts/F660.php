<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F660 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l1 + 2648));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B5; }
$l6 = (namespace\__loadI32($l1 + 2640));
if ((((namespace\__loadI64($l1 + 2656)) !== 0))) { goto B12; }
namespace\__store24($l4 + 8, 0, $l5, $l6);
F601::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 3203927417);
$l6 = (namespace\__loadI32($l4 + 8));
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l1 + 2640, (namespace\__loadI64($l4 + 24)), $l5, $l6);
B12:
F768::run($l0, ((($l6 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
B5:
namespace\f48(1601963708, 1);
namespace\__trap();
}
}
