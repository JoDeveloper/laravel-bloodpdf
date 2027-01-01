<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F729 {
public static function run($l0, $l1) {
$l2 = \abs($l1);
if ((($l2 < (100000000.0)))) { goto B0; }
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l2))[1])))) { goto B5; }
if ((($l2 != (INF)))) { goto B4; }
B5:
namespace\f99($l0, 48);
return;
B4:
F902::run($l0, $l1, 1000.0, 1000, 100, 1);
return;
B0:
F1630::run($l0, namespace\__sat_s64((($l1 * (1000.0)) + ((($l1 < (0.0))) ? (-0.5) : (0.5)))));
}
}
