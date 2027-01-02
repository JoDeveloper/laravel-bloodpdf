<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2344 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ($l0 + 776) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l1 + 152));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = 4294967295;
if ((($l2 === 4294967295))) { goto B15; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B15; }
F597::run($l3, $l4, $l2);
$l7 = (namespace\__loadI64($l3));
if (((($l7 & 255) !== 1))) { goto B14; }
$l7 = (($l7 >> 32) & 4294967295);
$t5 = namespace\__loadI64($l0 + 968);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B10; }
if ((((namespace\__loadI32((((namespace\__loadI32($l0 + 960)) + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 0))) { goto B14; }
$l6 = $l2;
B15:
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
$s0 = $l6;
return $s0;
B14:
$l2 = (namespace\__loadI32((((namespace\__loadI32($l1 + 144)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
continue 1;
}
B10:
namespace\f48(115107682, 27);
namespace\__trap();
}
}
