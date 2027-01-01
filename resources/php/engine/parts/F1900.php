<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1900 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
namespace\__zero24($l2 + 24);
$l4 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B15; }
F1885::run($l2, $l1, $l3);
if ((((namespace\__loadI328U($l2)) !== 1))) { goto B15; }
$l3 = (namespace\__loadI64($l2 + 16));
$l5 = (namespace\__loadF64($l2 + 8));
namespace\__storeF64((namespace\f74(($l2 + 24) & 0xFFFFFFFF, 8, 3579407263)), $l5);
continue 1;
}
B15:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 40)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 24)));
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
