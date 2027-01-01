<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1711 {
public static function run($l0, $l1, $l2) {
$l2 = \abs($l2);
$l1 = __fdiv($l1, $l2);
do {
do {
do {
do {
do {
$t0 = ($l0 + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } else { break 4; }
} while (false);
$l1 = \ceil($l1);
break 4;
} while (false);
$l1 = \floor($l1);
break 3;
} while (false);
$l1 = __ftrunc($l1);
break 2;
} while (false);
$l1 = \floor(($l1 + (0.5)));
} while (false);
return $l2 * $l1;
}
}
