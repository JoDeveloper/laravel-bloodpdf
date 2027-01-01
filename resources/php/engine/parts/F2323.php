<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2323 {
public static function run($l0, $l1, $l2) {
$l3 = 1;
if ((($l1 === 8419))) { goto B1; }
if ((($l1 === 65039))) { goto B1; }
if ((((($l1 + 4294839301) & 0xFFFFFFFF) < 5))) { goto B1; }
$t3 = F2324::run($l0, $l1, $l2);
$l3 = (int)((($l2 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)));
B1:
return $l3;
}
}
