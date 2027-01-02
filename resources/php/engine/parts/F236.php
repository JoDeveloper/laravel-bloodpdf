<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F236 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
if ((((namespace\__loadI328U($l1)) !== 5))) { goto B8; }
$l3 = (namespace\__loadI32($l1 + 32));
$l4 = (namespace\__loadI64($l1 + 40));
$l5 = (namespace\__loadI32($l1 + 8));
$l6 = (namespace\__loadI64($l1 + 16));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l7))) { goto B8; }
if (((F238::run($l2, $l5)))) { goto B25; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B7; }
F199::run($l0, $l5, $l3);
B25:
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 56) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B8:
return;
B7:
namespace\f48(1023555281, 19);
namespace\__trap();
}
}
