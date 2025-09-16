<?php

namespace Drupal\events_api\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Drupal\node\Entity\Node;

/**
 * Returns JSON for upcoming events.
 */
class EventsApiController extends ControllerBase {

  /**
   * Returns a JSON response with upcoming events.
   */
  public function upcomingEvents() {
    $events = [];

    // Load upcoming Event nodes, sorted by event_date.
    $query = \Drupal::entityQuery('node')
      ->condition('type', 'event')
      ->condition('status', 1)
      ->sort('field_event_date_time', 'ASC')
      ->range(0, 10) // limit 10
      ->accessCheck(TRUE);

    $nids = $query->execute();

    if (!empty($nids)) {
      $nodes = Node::loadMultiple($nids);
     

      foreach ($nodes as $node) {
         $image_url = '';
if ($node->hasField('field_images') && !$node->get('field_images')->isEmpty()) {
  $file = $node->get('field_images')->entity;
  if ($file) {
    $image_url = \Drupal::service('file_url_generator')->generateAbsoluteString($file->getFileUri());
  }
}
        $events[] = [
          'title' => $node->label(),
          'date' => $node->get('field_event_date_time')->value,
          'location' => $node->get('field_location')->value,
          'category' => $node->get('field_category')->entity ? $node->get('field_category')->entity->label() : '',
         // 'images' => $node->get('field_images')->entity ? file_create_url($node->get('field_images')->entity->getFileUri()) : '',
          'image' => $image_url,
          'summary' => $node->get('field_summary')->value,
          'body' => $node->get('body')->value,
        ];
      }
    }

    return new JsonResponse($events);
  }

}
