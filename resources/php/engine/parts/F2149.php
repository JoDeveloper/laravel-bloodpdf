<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2149 {
public static function run($l0) {
$l1 = 0.0;
do {
$l1 = \abs($l0);
$t0 = (((int)(($l1 < (0.08124285829863151)))) === 0);
if ($t0) { break 1; }
$s0 = __fdiv($l0, (4.5));
return $s0;
} while (false);
$t1 = F1621::run(__fdiv((($l1 + (1.09929682680944)) + (-1.0)), (1.09929682680944)), 2.2222222222222223);
$l1 = $t1;
return (($l0 < (0.0))) ? (-$l1) : $l1;
}
}
