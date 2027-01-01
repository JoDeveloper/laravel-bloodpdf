<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F453 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$t0 = namespace\__loadI32($l1);
$l4 = (namespace\__loadI64($l1 + 16));
$l5 = (int)(($l4 < -6917529027641081856));
$t2 = namespace\__loadI64($l1 + 8);
namespace\f98($l0, ($l5) ? $l1 : $t0, ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t2);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l4))) { goto B9; }
if ((($l4 === 0))) { goto B14; }
namespace\f99($l0, 32);
B14:
$t5 = namespace\__loadI32($l2);
F1812::run($l0, $t5);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
B9:
namespace\f99($l0, 93);
}
}
