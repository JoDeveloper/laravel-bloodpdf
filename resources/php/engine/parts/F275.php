<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F275 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$l6 = 0;
$l6 = 0;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = !__ltu64($l5, $l4);
if ($t1) { break 1; }
$l3 = __add64($l2, (((__ltu64($l5, $l3)) ? $l5 : (__add64($l3, -1))) << (2 & 63)));
$t2 = __ltu64($l1, (__add64($l3, 2)));
if ($t2) { break 1; }
$t3 = F259::run($l0, $l1, $l3);
$l6 = $t3;
} while (false);
return $l6;
}
}
