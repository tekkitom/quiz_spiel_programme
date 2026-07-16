#ifndef NETCLIENT_H
#define NETCLIENT_H

#include <QObject>
#include <QTcpSocket>

using namespace std;

class NetClient : public QObject
{
    Q_OBJECT
public:
    explicit NetClient(QObject *parent = nullptr);
    virtual ~NetClient();

public slots:
    virtual void readData() = 0;

signals:

private:
    QTcpSocket* tcpSoccket;
};

#endif // NETCLIENT_H
