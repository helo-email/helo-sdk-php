# Changelog

## 2.2.0

- Added a `mode` key to a message's or broadcast's `template`, taking a `TemplateMode`: `Liquid` (the
  default) renders full Liquid, `Simple` only replaces `{{ key }}` with values from `data`, and
  `None` sends the content as written.

## 2.1.0

- Added `unsubscribeMode` to channels.

## 2.0.0

- **Breaking**: Activity list endpoints now take a `cursor` pagination parameter (replaces `after` parameter, which deprecated).
- Added `eventId` to activity events response (a stable, unique identifier for each event).

## 1.3.0

- Added `validation` parameter to batch sending requests, allowing control over the processing behaviour of partial failures.

## 1.2.0

- Added `WebhookParser::parse()`, which verifies a webhook delivery's signature and decodes its body
  into the payload model for its event, such as `EmailBouncedWebhookPayload` or
  `DomainKeyVerifiedPayload`. It takes the same arguments as `WebhookSignature::verify()` and throws
  the same exceptions, and returns `null` for an event type this version does not know yet, so you
  can still acknowledge it.

## 1.1.0

- Fixed an empty `metadata`, `tracking`, `headers` or template `data` being sent as `[]`
  instead of `{}`, which the API rejects. A map with numeric keys is now sent as an object too.
- Fixed retries repeating requests that could be acted on twice: a `POST` without an
  idempotency key is no longer retried after a network error or a `5xx`. A `Retry-After` of more
  than 8 seconds is now returned as the error rather than retried early.
- Fixed a request the HTTP client can't send (an invalid request, say) being retried and reported
  as `ApiConnectionException`; it is now thrown as `HeloException` straight away. Only network
  failures are retried.
- `sendTransactional`, `sendTransactionalBatch`, `sendBroadcast` and `sendBroadcastMessage` now
  generate an idempotency key when you don't pass `idempotencyKey`, and send the same key on
  every retry, so a send whose response was lost is never sent twice.
- Added `nullFields` to `templates->update()` and `webhooks->update()`, to clear a field:
  `$helo->templates->update(id: $templateId, nullFields: ['text'])`.
- An enum property on a response model now holds the raw string for a value added to the API
  after this release, instead of throwing `ValueError`, so its type is `Enum|string`. Compare
  against cases with `===`; check `instanceof` before reading `->value`.

## 1.0.0

- Initial release of the PHP SDK.
