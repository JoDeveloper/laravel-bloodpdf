<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2744 {
public static function run($l0, $l1, $l2) {
do {
do {
$t0 = (($l0 & 0xFFFFFFFF)) & 1;
if ($t0) { break 1; }
$t1 = F2745::run($l1, $l2);
$l2 = $t1;
break 2;
} while (false);
$t2 = F2746::run($l1, $l2);
$l2 = $t2;
} while (false);
return ((((__add64($l0, 1)) & 2) === 0)) ? $l2 : (-$l2);
}
}
