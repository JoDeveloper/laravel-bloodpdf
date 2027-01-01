<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2753 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
$t0 = (((int)(($l1 < ($l0 * (0.4375))))) === 0);
if ($t0) { break 1; }
do {
$t1 = (((int)(($l1 < ($l0 * (3.725290298461914E-9))))) === 0);
if ($t1) { break 1; }
$l3 = __fdiv($l1, $l0);
break 4;
} while (false);
$l4 = __fdiv((1.0), $l0);
$l3 = $l1 * $l4;
F2757::run($l2, $l3, $l0);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l0 = ((1.0) - ($l3 * $l3)) * ($l4 * (($l1 - $t2) - $t3));
$l1 = 0.0;
break 2;
} while (false);
do {
do {
do {
$t4 = ($l1 < ($l0 * (1.1875)));
if ($t4) { break 1; }
$t5 = (((int)(($l1 < ($l0 * (2.4375))))) === 0);
if ($t5) { break 2; }
$l3 = __fdiv((($l1 - $l0) + ($l0 * (-0.5))), ($l0 + ($l1 * (1.5))));
$l0 = 1.3903311031230998E-17;
$l1 = 0.982793723247329;
break 4;
} while (false);
$t6 = ($l1 < ($l0 * (0.6875)));
if ($t6) { break 2; }
$l3 = __fdiv(($l1 - $l0), ($l0 + $l1));
$l0 = 3.061616997868383E-17;
$l1 = 0.7853981633974483;
break 3;
} while (false);
$l3 = 1.5707963267948966;
$t7 = ($l1 >= ($l0 * (7.378697629483821E+19)));
if ($t7) { break 3; }
$l3 = __fdiv((-$l0), $l1);
$l0 = 6.123233995736766E-17;
$l1 = 1.5707963267948966;
break 2;
} while (false);
$l3 = __fdiv((($l1 + $l1) - $l0), (($l0 + $l0) + $l1));
$l0 = 2.2698777452961687E-17;
$l1 = 0.4636476090008061;
} while (false);
$t8 = F2758::run($l3, $l1, $l0);
$l3 = $t8;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}
}
