#ifndef NETSERVER_H
#define NETSERVER_H

#include <QObject>

class NetServer : public QObject
{
    Q_OBJECT
public:
    explicit NetServer(QObject *parent = nullptr);

signals:
};

#endif // NETSERVER_H
