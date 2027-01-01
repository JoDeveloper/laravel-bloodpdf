<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1476 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = $l2;
if ((($l2 < $l3))) { goto B1; }
$l4 = $l2;
if ((($l3 != $l3))) { goto B1; }
$l4 = $l3;
if ((($l2 != $l3))) { goto B1; }
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
B1:
return ((F911::run(namespace\__fdiv($l0, $l2), namespace\__fdiv($l1, $l3))) + (-1.0)) * $l4;
}
}
