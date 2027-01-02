<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F85 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l8 = 0;
$l4 = (namespace\__loadI64($l0));
$l5 = ((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l2;
$l2 = (namespace\__loadI64($l0 + 8));
$l2 = ((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l4;
$l6 = ($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI32($l0 + 16));
$l1 = (namespace\__loadI32($l0 + 20));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 >= $l3))) { goto B16; }
if ((($l2 === $l4))) { goto B21; }
if ((($l5 === $l4))) { goto B15; }
if ((($l1 >= 32))) { goto B14; }
$l8 = ($l1 + 8) & 0xFFFFFFFF;
namespace\__storeI32($l0 + 20, $l8);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
namespace\__storeI64($l0, $l4);
$l7 = (((namespace\__loadI328U($l6)) << ($l1 & 31)) & 0xFFFFFFFF) | $l7;
namespace\__storeI32($l0 + 16, $l7);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l1 = $l8;
continue 1;
B21:
break;
}
namespace\__storeI328($l0 + 24, 1);
B16:
return;
B15:
namespace\f48(1995207126, 22);
namespace\__trap();
B14:
F47::run(1995207126, 20);
namespace\__trap();
}
}
