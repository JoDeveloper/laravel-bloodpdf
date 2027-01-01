<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2755 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l3 = $l1 * $l2;
__storeF64($l0, $l3);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l1))[1]) & -134217728)))[1];
$l5 = $l1 - $l4;
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & -134217728)))[1];
$l2 = $l2 - $l1;
__storeF64($l0 + 8, ($l5 * $l2) + (($l5 * $l1) + ((($l4 * $l1) - $l3) + ($l2 * $l4))));
}
}
