<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1298 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l5 = 0.0;
$l6 = 0.0;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
$l4 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B6; }
$l5 = (namespace\__loadF64((($l0 + 4294967288) & 0xFFFFFFFF)));
$t2 = namespace\__loadF64((($l0 + 8) & 0xFFFFFFFF));
$l6 = $l5 + $t2;
$l4 = (((namespace\__loadF64($l0)) > (0.0))) ? ((($l5 < $l3)) ? ((($l6 > $l2)) ? ((($l4 == $l2)) ? $l6 : ((($l6 < $l4)) ? $l6 : $l4)) : $l4) : $l4) : $l4;
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 40) & 0xFFFFFFFF;
continue 1;
}
B6:
return $l4;
}
}
