<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1253 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0.0;
$l2 = 0.0;
$l3 = 0;
$l1 = 0.0;
do {
$t0 = __loadI328U($l0 + 11);
$t1 = ($t0 !== 255);
if ($t1) { break 1; }
do {
do {
$t2 = __loadI328U($l0 + 12);
$t3 = ($t2 + 4294967294) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 2; } else { break 3; }
} while (false);
$t4 = __loadF64($l0);
$t5 = F963::run($t4);
$s0 = $t5 * (0.5);
return $s0;
} while (false);
$t6 = __loadF64($l0);
$l2 = $t6;
$t7 = (((int)(($l2 >= (1.5)))) === 0);
if ($t7) { break 1; }
$l1 = 0.375;
$l2 = \floor((__fdiv(((\floor((($l2 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
$t8 = ($l2 < (1.0));
if ($t8) { break 1; }
$l3 = \unpack('q', \pack('e', $l2))[1];
$t9 = __ltu64(9218868437227405312, $l3);
if ($t9) { break 1; }
$l1 = (((($l2 > (1.0))) ? $l2 : (\unpack('e', \pack('q', ($l3 & 4607182418800017408)))[1])) * (0.75)) * (0.5);
} while (false);
return $l1;
}
}
