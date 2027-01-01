<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2201 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if ((($l2 > 128))) { goto B6; }
$l4 = (namespace\__loadI64($l0 + 152));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B6; }
$l5 = (namespace\__loadI32($l0 + 144));
$l6 = ($l5 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l6 + 26) & 0xFFFFFFFF))) !== 1))) { goto B6; }
F2056::run($l0, $l1, $l3);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l6 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (namespace\__loadI32($l1));
if ((($l1 === 4294967295))) { goto B6; }
F2201::run($l0, $l1, $l2, $l3);
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B5; }
$l1 = ((($l5 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
B6:
return;
B5:
namespace\f48(2062150519, 56);
namespace\__trap();
}
}
