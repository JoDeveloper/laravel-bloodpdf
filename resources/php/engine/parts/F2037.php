<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2037 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = 0;
if ((($l4 === 0))) { goto B6; }
$t1 = namespace\__loadI32($l1);
$l6 = (namespace\__loadI64($l1 + 16));
$l7 = (int)(($l6 < -6917529027641081856));
$t3 = namespace\__loadI64($l1 + 8);
namespace\f98($l0, ($l7) ? $l1 : $t1, ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t3);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l5))) { goto B15; }
$t5 = namespace\__loadI32($l3);
F1811::run($l0, $l2, $l5, $t5);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B15:
namespace\f98($l0, 1068493, 3);
B6:
}
}
