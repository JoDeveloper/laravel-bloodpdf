<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2578 {
public static function run($l0, $l1, $l2) {
$l4 = 0;
$l3 = (F2579::run($l1));
if (((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B3; }
F2566::run($l2);
$l4 = (\is_int($v64 = $l3 + 8) ? $v64 : namespace\__add64($l3, 8));
$l1 = (F2582::run($l4));
if ((($l1 === 0))) { goto B2; }
$t4 = namespace\__loadI64(0 + 1297832);
namespace\__storeI64(0 + 1297832, (\is_int($v64 = $t4 + $l4) ? $v64 : namespace\__add64($t4, $l4)));
namespace\__storeI64((((($l1 & 0xFFFFFFFF)) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI64($l0, $l1);
return;
B3:
F24::run(7, $l2);
namespace\__trap();
B2:
F24::run(7, $l2);
namespace\__trap();
}
}
