<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2584 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l1 = (namespace\__loadI64(0 + 1297824));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l1 ^ \PHP_INT_MIN) < (-2 ^ \PHP_INT_MIN)))) { goto B8; }
$s0 = 0;
return $s0;
B8:
$l2 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l3 = (namespace\__loadI64(0 + 1297824));
namespace\__storeI64(0 + 1297824, (($l3 === $l1)) ? $l2 : $l3);
if ((($l3 !== $l1))) { goto B18; }
namespace\__storeI64((((($l0 & 0xFFFFFFFF)) + 376) & 0xFFFFFFFF), $l2);
$s0 = $l2;
return $s0;
B18:
$l1 = $l3;
continue 1;
}
return $s0;
}
}
